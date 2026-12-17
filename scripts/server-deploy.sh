#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
CMS="$ROOT/allomate-WebNCMS"

echo "Deploying DottScale from $ROOT"

if [[ ! -d "$CMS" ]]; then
  echo "allomate-WebNCMS is missing. Commit the CMS into this repo first."
  exit 1
fi

cd "$CMS"

composer install --no-dev --optimize-autoloader --no-interaction \
  --ignore-platform-req=ext-fileinfo \
  --ignore-platform-req=ext-dom \
  --ignore-platform-req=ext-xml || true

php artisan migrate --force || true
php artisan storage:link || true
php artisan view:clear || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

cd "$ROOT"
if command -v npm >/dev/null 2>&1 && [[ -f package.json ]]; then
  npm ci --omit=dev
  npm run build:css
fi

echo "Deploy finished."
