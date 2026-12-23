# Deploy ke Hostinger

Panduan ini untuk paket **Web/Cloud Hosting** yang punya akses SSH. Jika paket kalian VPS, pakai [panduan VPS Hostinger](https://www.hostinger.com/in/tutorials/how-to-deploy-laravel/). Letak menu hPanel bisa berubah, jadi ikuti tampilan yang kalian lihat.

**Deadline kode: 27 Des 2026.** Lakukan deploy pertama beberapa hari sebelumnya supaya ada waktu memperbaiki masalah.

Ganti teks berikut di semua perintah:

| Tulisan | Ganti dengan | Contoh |
| --- | --- | --- |
| `DOMAIN` | domain tanpa `www` | `gizitumbuh.com` |
| `USER`, `HOST` | dari hPanel → SSH Access | `u123456789`, `123.45.67.89` |
| `65002` | port SSH di hPanel, jika berbeda | `65002` |

Tanda **[laptop]** berarti dijalankan di laptop dari folder proyek, **[server]** berarti di dalam SSH.

## 1. Siapkan kode [laptop]

Server mengambil kode dari branch `main`, jadi semua perubahan harus sudah di-merge dan di-push ke `main`.

```bash
php artisan test
./vendor/bin/pint --test
npm ci
npm run build
```

Semua harus lolos. `npm run build` menghasilkan folder `public/build` yang nanti diunggah terpisah (folder ini tidak ada di Git).

## 2. Siapkan hPanel

1. **PHP:** Websites → Manage → PHP Configuration → pilih **PHP 8.5** (sama dengan versi yang dipakai untuk test) atau 8.4. **PHP 8.3 tidak bisa**, karena paket di `composer.lock` butuh PHP ≥ 8.4.1, padahal 8.3 adalah [bawaan website baru](https://www.hostinger.com/support/1575755-how-to-change-the-php-version-of-your-hostinger-hosting-plan/). Pastikan ekstensi `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, dan `dom` aktif.
2. **SSL:** Security → SSL → pasang SSL gratis, tunggu aktif, lalu nyalakan **Force HTTPS**. Kerjakan ini dulu, karena di mode production semua link dibuat `https`.
3. **Database:** Databases → buat database dan user MySQL. Catat nama database, user, dan password lengkap dengan awalan `u123456789_`.
4. **SSH:** Advanced → SSH Access → aktifkan. Catat host, port, username, dan password.

## 3. Deploy pertama

### 3a. Masuk dan cek versi PHP [server]

```bash
ssh -p 65002 USER@HOST
php -v
```

Versi PHP di SSH bisa berbeda dari pilihan untuk website. Jika hasilnya di bawah 8.4, jalankan ini (ulangi setiap kali login SSH):

```bash
export PATH=/opt/alt/php85/usr/bin:$PATH
php -v
```

Jika foldernya tidak ada, lihat pilihan yang tersedia dengan `ls /opt/alt`.

### 3b. Ambil kode dan pasang paket [server]

Kode ditaruh di luar `public_html` supaya `.env` dan source code tidak bisa dibuka lewat browser.

```bash
cd ~/domains/DOMAIN
git clone https://github.com/Erlangga2207/gizitumbuh.git app
cd app
php $(command -v composer2) install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
nano .env
```

Jika repo private, `git clone` meminta login. Isi password dengan *personal access token* GitHub, bukan password akun.

### 3c. Isi `.env` [server]

Ubah baris berikut dan biarkan baris lain. Simpan di nano dengan `Ctrl+O`, `Enter`, lalu `Ctrl+X`.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://DOMAIN
LOG_LEVEL=error

DB_HOST=localhost
DB_DATABASE=u123456789_gizitumbuh
DB_USERNAME=u123456789_gizi
DB_PASSWORD="password database"

SESSION_SECURE_COOKIE=true

ADMIN_EMAIL=email-admin-kalian
ADMIN_PASSWORD="password kuat, bukan password demo"
```

`SESSION_SECURE_COOKIE` belum ada di file, jadi tambahkan sendiri. Password yang berisi `#`, spasi, atau `$` sebaiknya diapit tanda petik tunggal `'...'`.

### 3d. Isi database [server]

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan db:seed --class=DemoSeeder --force
php artisan optimize
```

- Urutannya penting: **seed dulu, baru `optimize`**. Setelah `optimize`, seeder admin tidak bisa membaca `.env`.
- `DemoSeeder` membuat akun demo untuk juri. Password akun ini tertulis di repo, jadi jangan simpan data asli di sana.

### 3e. Unggah hasil build [laptop]

Buka terminal baru di folder proyek:

```bash
scp -P 65002 -r public/build USER@HOST:domains/DOMAIN/app/public/
```

### 3f. Arahkan domain ke folder `public` [server]

```bash
cd ~/domains/DOMAIN
mv public_html public_html_backup
ln -s ~/domains/DOMAIN/app/public public_html
```

Buka `https://DOMAIN`. Jika beranda tampil lengkap dengan gaya dan logo, lanjut ke bagian 4.

<details>
<summary><strong>Jika symlink tidak jalan (error 403/404 di semua halaman)</strong></summary>

Pakai [cara resmi Hostinger](https://www.hostinger.com/support/6152127-how-to-deploy-laravel-at-hostinger/): proyek ditaruh di `public_html`, lalu semua permintaan diarahkan ke `public/`.

```bash
cd ~/domains/DOMAIN/app
php artisan optimize:clear     # cache lama berisi path folder "app", wajib dibuang sebelum dipindah
cd ..
rm public_html
mv app public_html
cd public_html
cat > .htaccess <<'EOF'
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteCond %{HTTP_HOST} ^www\.(.+)$ [NC]
  RewriteRule ^ https://%1%{REQUEST_URI} [L,R=301]
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteRule ^(.+)/$ /$1 [L,R=301]
  RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
EOF
php artisan optimize
```

`rm public_html` di sini hanya menghapus symlink, bukan isi folder. Jika muncul pesan "Is a directory", **berhenti**, karena berarti itu bukan symlink. Setelah ini, folder proyek di semua perintah berubah dari `app` menjadi `public_html`. Jika web masih error tepat setelah dipindah, tunggu beberapa menit karena PHP masih menyimpan path lama.

</details>

## 4. Cek setelah deploy

Keamanan:

- [ ] `https://DOMAIN/.env` menghasilkan 403 atau 404.
- [ ] `https://DOMAIN/tidak-ada` menampilkan halaman 404 berbahasa Indonesia, tanpa stack trace.
- [ ] `http://DOMAIN` pindah ke `https://`, dan `https://www.DOMAIN` pindah ke versi tanpa `www`.
- [ ] Login admin memakai password dari `.env`.

Fungsi:

- [ ] Skenario demo di `PRD.md` §9 berjalan, dicoba juga di HP.
- [ ] Grafik pertumbuhan muncul di detail anak akun demo.
- [ ] `php artisan tinker --execute="echo App\Models\GrowthReference::count();"` menghasilkan 730.

SEO:

- [ ] `https://DOMAIN/robots.txt` dan `https://DOMAIN/sitemap.xml` memakai domain asli dengan `https`, bukan `localhost`.
- [ ] Kirim link beranda ke WhatsApp. Gambar logo dan deskripsi muncul di pratinjau.

Terakhir, isi link live di `README.md`.

## 5. Daftarkan ke Google

Kode sudah menyediakan sitemap, canonical, data terstruktur artikel, dan `noindex` untuk halaman privat. Google tetap perlu diberi tahu bahwa web ini ada:

1. Buka [Google Search Console](https://search.google.com/search-console) → **Add property** → pilih **Domain** → isi `DOMAIN`.
2. Salin kode TXT yang diberikan. Di hPanel buka **DNS Zone Editor**, tambah record `TXT` dengan nama `@` dan isi kode itu, lalu klik **Verify**. Jika gagal, tunggu DNS menyebar dan coba lagi.
3. Menu **Sitemaps** → kirim `https://DOMAIN/sitemap.xml`.
4. Menu **URL Inspection** → masukkan beranda, `/cek`, dan `/edukasi` satu per satu → **Request indexing**.
5. Cek satu artikel di [Rich Results Test](https://search.google.com/test/rich-results) dan beranda di [PageSpeed Insights](https://pagespeed.web.dev).

Pengindeksan bisa makan waktu beberapa hari sampai beberapa minggu, dan peringkat tidak bisa dijamin. Untuk juri, bagikan link langsung.

## 6. Update berikutnya

Setelah perubahan masuk ke `main`:

```bash
# [laptop] hanya jika tampilan, CSS, atau JS berubah
npm run build
scp -P 65002 -r public/build USER@HOST:domains/DOMAIN/app/public/

# [server]
cd ~/domains/DOMAIN/app
bash deploy.sh
```

Setiap kali `.env` di server diubah, jalankan `php artisan optimize` supaya nilainya terbaca.

**Jangan menjalankan `db:seed` lagi di production** tanpa alasan. Artikel dan pemetaan akan kembali ke isi awal, sehingga perubahan dari panel admin hilang.

## 7. Jika ada masalah

| Gejala | Penyebab dan solusi |
| --- | --- |
| `composer install` gagal: "requires php >=8.4.1" | PHP di SSH terlalu lama. Ulangi langkah 3a. |
| Website error "Composer detected issues in your platform" | Versi PHP website masih 8.3. Ganti di PHP Configuration. |
| "Vite manifest not found" atau tampilan tanpa gaya | `public/build` belum diunggah (3e). |
| Error 500 | Lihat `tail -n 50 storage/logs/laravel.log`. **Jangan** menyalakan `APP_DEBUG` di production. |
| "Access denied for user" | Data DB di `.env` salah. Perbaiki, lalu `php artisan optimize`. |
| "Permission denied" di `storage` | `chmod -R 775 storage bootstrap/cache` |
| Login gagal terus dengan error 419 | HTTPS belum aktif, atau web dibuka lewat alamat selain `APP_URL`. |
| Akun admin tidak ada | `php artisan config:clear`, lalu `php artisan db:seed --class=AdminUserSeeder --force`, lalu `php artisan optimize`. |
| Redirect berputar terus | Domain utama disetel ke `www` di hPanel. Ganti ke versi tanpa `www`. |
| Web terus menampilkan 503 | `deploy.sh` berhenti di tengah. Perbaiki errornya, lalu `php artisan up`. |

## 8. Cadangan

- Ekspor database dari phpMyAdmin setelah semuanya beres.
- Guidebook mengizinkan link video YouTube sebagai pengganti live demo. Rekam pada 26 Des untuk berjaga-jaga, tetapi **utamakan link live** karena babak final menilai fungsionalitas di lingkungan live.
