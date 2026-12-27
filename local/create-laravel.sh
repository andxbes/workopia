#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [[ ! -f .env ]]; then
  echo "Missing .env. Copy .env.example to .env first."
  exit 1
fi

bash "$ROOT/local/generate-certs.sh"

if [[ -d local/.env ]]; then
  echo "local/.env is a directory. Remove it and create an empty file instead."
  exit 1
fi

if [[ ! -f local/.env ]]; then
  echo "Creating empty local/.env for Laravel to fill during install..."
  touch local/.env
fi

if [[ -f app/artisan ]]; then
  echo "Laravel is already installed in app/."
  exit 1
fi

env_get() {
  local key="$1"
  local line
  line="$(grep -E "^${key}=" .env | tail -n 1 || true)"
  line="${line#*=}"
  line="${line%\"}"
  line="${line#\"}"
  printf '%s' "$line"
}

DB_USERNAME="$(env_get DB_USERNAME)"
DB_DATABASE="$(env_get DB_DATABASE)"

echo "Starting Docker stack..."
docker compose up -d --build
docker compose up -d --force-recreate phpfpm nginx

echo "Waiting for PostgreSQL..."
for _ in $(seq 1 30); do
  if docker compose exec -T postgres pg_isready -U "${DB_USERNAME}" -d "${DB_DATABASE}" >/dev/null 2>&1; then
    break
  fi
  sleep 1
done

if ! docker compose exec -T postgres pg_isready -U "${DB_USERNAME}" -d "${DB_DATABASE}" >/dev/null 2>&1; then
  echo "PostgreSQL is not ready."
  exit 1
fi

echo "Creating Laravel project in a temporary directory..."
docker compose exec -T phpfpm sh -lc '
  set -eu
  tmp=/tmp/laravel-src
  rm -rf "$tmp"
  composer create-project laravel/laravel "$tmp" --prefer-dist --no-interaction
  mkdir -p /app
  tar -C "$tmp" --exclude=.env -cf - . | tar -C /app -xf -
  # Write through the bind-mounted /app/.env instead of replacing the mount point.
  cat "$tmp/.env" > /app/.env
  rm -rf "$tmp"
  rm -f /app/.gitkeep
'

echo "Applying Docker Vite config for host npm run dev..."
cp "$ROOT/local/vite.config.js" "$ROOT/app/vite.config.js"
cp "$ROOT/.nvmrc" "$ROOT/app/.nvmrc"

echo "Laravel wrote its .env to local/.env."

if ! grep -qE "^APP_KEY=base64:.+" local/.env; then
  echo "Generating APP_KEY..."
  docker compose exec -T phpfpm php artisan key:generate --force
else
  echo "APP_KEY is already set in local/.env."
fi

echo "Running migrations..."
docker compose exec -T phpfpm php artisan migrate --force

echo "Laravel is ready: http://localhost"
echo "Frontend dev mode: cd app && nvm use && npm install && npm run dev"
