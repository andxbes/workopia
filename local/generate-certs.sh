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

if [[ -f "$KEY" && -f "$CRT" ]]; then
  echo "Local HTTPS certificates already exist."
  exit 0
fi

if ! command -v openssl >/dev/null 2>&1; then
  echo "openssl is required to generate local HTTPS certificates."
  exit 1
fi

echo "Generating local HTTPS certificates for localhost..."
openssl req -x509 -nodes -newkey rsa:2048 \
  -keyout "$KEY" \
  -out "$CRT" \
  -days 825 \
  -subj "/CN=localhost" \
  -addext "subjectAltName=DNS:localhost,IP:127.0.0.1"

chmod 644 "$CRT"
chmod 600 "$KEY"
echo "Wrote $CRT and $KEY"
