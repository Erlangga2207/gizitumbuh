#!/usr/bin/env bash
# Update di server Hostinger (lihat docs/DEPLOYMENT.md bagian "Update berikutnya").
# Unggah public/build dari laptop DULU, lalu jalankan di folder app via SSH: bash deploy.sh
set -euo pipefail

# composer.lock butuh PHP >= 8.4.1, sedangkan php di SSH bisa berbeda dari pilihan di hPanel.
if ! php -r 'exit(PHP_VERSION_ID >= 80401 ? 0 : 1);'; then
    export PATH="/opt/alt/php85/usr/bin:$PATH"
fi
php -r 'if (PHP_VERSION_ID < 80401) { echo "PHP ", PHP_VERSION, " terlalu lama, butuh >= 8.4.1\n"; exit(1); }'

COMPOSER="$(command -v composer2 || command -v composer)"

git pull --ff-only origin main
php artisan down
php "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize
php artisan up
echo "Selesai. Jika gagal di tengah jalan, perbaiki lalu jalankan: php artisan up"
