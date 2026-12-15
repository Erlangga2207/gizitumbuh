#!/usr/bin/env bash
# Update di server Hostinger (lihat docs/DEPLOYMENT.md §3). Jalankan di folder app via SSH.
# Aset Vite di-build di laptop: npm ci && npm run build, lalu scp -r public/build ke server.
set -euo pipefail

php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan up
echo "Selesai. Jangan lupa unggah public/build dari laptop jika aset berubah."
