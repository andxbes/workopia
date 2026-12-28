#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
CERT_DIR="$ROOT/nginx/certs"
KEY="$CERT_DIR/server.key"
CRT="$CERT_DIR/server.crt"

mkdir -p "$CERT_DIR"

if [[ -d "$KEY" || -d "$CRT" ]]; then
  echo "nginx/certs/server.key or server.crt is a directory. Remove it and generate the certificates again."
  exit 1
fi

cert_is_trusted() {
  [[ -f "$KEY" && -f "$CRT" ]] || return 1
  command -v openssl >/dev/null 2>&1 || return 1
  openssl x509 -in "$CRT" -noout -issuer 2>/dev/null | grep -qi 'mkcert'
}

if cert_is_trusted; then
  echo "Local HTTPS certificates already exist."
  exit 0
fi

if ! command -v mkcert >/dev/null 2>&1; then
  echo "mkcert is required to generate trusted local HTTPS certificates."
  echo "Install it with: sudo pacman -S mkcert nss"
  exit 1
fi

if [[ -f "$KEY" || -f "$CRT" ]]; then
  echo "Replacing existing HTTPS certificates with mkcert certificates..."
fi

echo "Installing local mkcert CA into the system and browsers..."
mkcert -install

echo "Generating trusted HTTPS certificates for localhost..."
mkcert -cert-file "$CRT" -key-file "$KEY" localhost 127.0.0.1 ::1

chmod 644 "$CRT"
chmod 600 "$KEY"
echo "Wrote $CRT and $KEY"

if docker compose -f "$ROOT/docker-compose.yml" ps --status running --services 2>/dev/null | grep -qx nginx; then
  echo "Restarting nginx to load the new certificates..."
  docker compose -f "$ROOT/docker-compose.yml" restart nginx
fi
