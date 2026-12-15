# Deploy ke Hostinger

> **Cek dulu jenis paket Hostinger kalian** di hPanel: *Web/Cloud Hosting* (shared) atau *VPS*. Panduan di bawah untuk **Web/Cloud Hosting**. Jika VPS, gunakan panduan resmi Hostinger: [How to deploy Laravel on a VPS](https://www.hostinger.com/my/tutorials/how-to-deploy-laravel/).

Laravel 13 butuh **PHP ≥ 8.3** ([Laravel 13 release notes](https://laravel.com/docs/13.x/releases)). Langkah umum shared hosting dirangkum dari [panduan deploy Laravel 13 di shared hosting](https://dev.to/itxshakil/how-to-deploy-laravel-13-on-shared-hosting-without-moving-files-11hj) dan [panduan Hostinger](https://www.hostinger.com/support/6152127-how-to-deploy-laravel-8-at-hostinger/). Detail menu hPanel bisa berubah, jadi ikuti tampilan yang kalian lihat.

## 0. Persiapan sekali saja (hPanel)

1. **Websites → (domain) → Advanced → PHP Configuration:** pilih PHP 8.3 atau lebih baru. Pastikan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `bcmath`, `intl` aktif.
2. **Databases → MySQL Databases:** buat database dan user. Catat nama DB, user, dan password (biasanya diawali prefix seperti `u123456789_`). Host DB umumnya `localhost`.
3. **Advanced → SSH Access:** aktifkan SSH, lalu catat host, port, dan username.
4. **SSL:** aktifkan SSL gratis untuk domain.

## 1. Deploy pertama

```bash
# Login SSH
ssh -p <port> <user>@<host>

# Clone di luar public_html supaya .env dan source code tidak bisa diakses publik
cd ~/domains/<domain>
git clone https://github.com/<akun>/<repo>.git app
cd app

composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
nano .env    # isi bagian di bawah
```

Isi `.env` production:

```
APP_NAME=GiziTumbuh
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domain>
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=u123_gizitumbuh
DB_USERNAME=u123_gizi
DB_PASSWORD=<rahasia>
SESSION_SECURE_COOKIE=true
ADMIN_EMAIL=<email admin>
ADMIN_PASSWORD=<password kuat, bukan password demo>
```

```bash
php artisan migrate --force
php artisan db:seed --force        # GrowthReference, Admin, Article
php artisan db:seed --class=DemoSeeder --force   # hanya untuk akun demo juri
chmod -R 775 storage bootstrap/cache
```

**Arahkan web root ke folder `public/`** dengan symlink (cara paling bersih):

```bash
cd ~/domains/<domain>
mv public_html public_html_backup
ln -s ~/domains/<domain>/app/public public_html
```

Jika symlink tidak diizinkan, pakai cara alternatif: `.htaccess` di root project yang me-rewrite ke `public/` (lihat panduan dev.to di atas). Lalu pastikan `https://<domain>/.env` menghasilkan **403/404**.

## 2. Aset frontend (Vite)

Shared hosting biasanya tidak menyediakan Node.js, jadi build dilakukan di laptop:

```bash
# di laptop
npm ci && npm run build
scp -P <port> -r public/build <user>@<host>:~/domains/<domain>/app/public/
```

Jika muncul error "Vite manifest not found", artinya langkah ini belum dilakukan.

## 3. Update berikutnya

```bash
ssh ... && cd ~/domains/<domain>/app
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize          # config, route, view, dan event cache
php artisan up
# lalu dari laptop: npm run build && scp public/build (langkah 2)
```

Buat script `deploy.sh` berisi perintah di atas supaya tidak ada langkah yang terlewat.

## 4. Checklist setelah deploy

- [ ] `APP_DEBUG=false`: buka URL yang tidak ada, pastikan halaman 404 tidak menampilkan stack trace.
- [ ] `/.env` tidak bisa diakses.
- [ ] HTTPS aktif dan HTTP di-redirect ke HTTPS.
- [ ] Skenario demo di `PRD.md` §9 berjalan.
- [ ] Login admin memakai password dari `.env`, bukan password demo.
- [ ] Tabel `growth_references` berisi 730 baris.

## 5. Video cadangan

Guidebook mengizinkan link video YouTube sebagai pengganti live demo. Rekam video demo pada 26 Des sebagai cadangan jika hosting bermasalah, tetapi **utamakan link live** karena babak final menilai fungsionalitas di lingkungan live.
