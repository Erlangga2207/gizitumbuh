# GiziTumbuh

**Nutrisi Hari Ini, Masa Depan Lebih Baik.**

GiziTumbuh adalah web untuk orang tua yang ingin **mengecek status gizi anak usia 0–60 bulan** dari berat badan, panjang atau tinggi badan, dan umur. Perhitungannya mengikuti **Permenkes No. 2 Tahun 2020** (WHO Child Growth Standards). Setelah hasil keluar, GiziTumbuh langsung menampilkan **artikel edukasi yang sesuai kondisi anak tersebut**.

GiziTumbuh adalah alat bantu skrining dan edukasi, **bukan alat diagnosis**.

Dibuat untuk IT Competition 2026, cabang Web Development (subtema Kesehatan).

![Beranda GiziTumbuh](docs/screenshots/beranda.jpg)

- **Link live:** _(isi setelah deploy, contoh: https://gizitumbuh.example)_
- **Repo:** https://github.com/Erlangga2207/gizitumbuh

## Fitur

| Fitur | Keterangan |
| --- | --- |
| Cek status gizi tanpa akun | 6 field, hasil tidak disimpan, rate limit 30/menit per IP |
| Hasil yang mudah dipahami | z-score dan kategori untuk BB/U, PB/U atau TB/U, BB/PB atau BB/TB, skala visual −3 sampai +3, tingkat keseluruhan, dan langkah berikutnya |
| Edukasi personal | 1–3 artikel dipilih sesuai kategori hasil (terberat dulu), aturan umur < 6 bulan dan 6–23 bulan |
| Akun orang tua | Daftar, masuk, keluar. Rate limit login 5/menit per email + IP |
| Data anak dan riwayat | CRUD anak, satu pengukuran per anak per tanggal, z-score disimpan sebagai snapshot |
| Grafik pertumbuhan | Chart.js, tiga tab, garis −3/−2/0/+2/+3 SD, area di bawah −2 SD diwarnai, alternatif tabel |
| Artikel publik | Filter topik, Markdown dirender aman, daftar sumber di setiap artikel |
| Panel admin | CRUD artikel + sumber, pemetaan kategori ke artikel (langsung mengubah rekomendasi) |
| Tentang & Metodologi | Sumber data, rumus, tabel kategori, batasan, data yang disimpan |

## Tech stack dan alasannya

| Teknologi | Alasan |
| --- | --- |
| **Laravel 13** (PHP ≥ 8.4) | Validasi (Form Request), Policy/Gate, rate limiter, dan CSRF sudah bawaan, jadi aspek keamanan bisa dijelaskan baris per baris. |
| **MySQL 8** | Tersedia di Hostinger. Constraint `UNIQUE` dan foreign key menjaga data tetap konsisten. Test memakai SQLite in-memory agar cepat. |
| **Blade + Tailwind CSS v4 + Alpine.js** | Render di server (cepat di HP dan sinyal lemah), tanpa SPA. Tailwind v4 memakai token desain dari `design/app.css`. Alpine untuk interaksi kecil (menu, tab, posisi ukur otomatis). |
| **Chart.js** | Grafik garis yang ringan. Dimuat terpisah (dynamic import) hanya di halaman detail anak. |
| **Auth manual** (`Auth` facade) | Tanpa starter kit, supaya tim bisa menjelaskan setiap baris saat tanya jawab. |
| **PHPUnit** | Runner bawaan Laravel 13. |

Font Plus Jakarta Sans di-bundle lewat plugin font Laravel Vite (self-hosted, tanpa request ke pihak ketiga).

## Instalasi lokal

Prasyarat: PHP ≥ 8.4 (ekstensi `pdo_mysql`, `mbstring`, `intl`, `fileinfo`), Composer, Node.js ≥ 20, MySQL 8.

```bash
git clone https://github.com/Erlangga2207/gizitumbuh.git
cd gizitumbuh
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buka `.env`, lalu isi:

```
DB_DATABASE=gizitumbuh     # buat dulu database kosong ini di MySQL
DB_USERNAME=root
DB_PASSWORD=
ADMIN_EMAIL=admin@gizitumbuh.test
ADMIN_PASSWORD=<password admin lokal>
```

Lalu:

```bash
php artisan migrate --seed               # tabel + 730 baris data WHO + admin + 9 artikel
php artisan db:seed --class=DemoSeeder   # akun demo + 2 anak dengan riwayat 6 bulan
composer run dev                         # atau: php artisan serve  dan  npm run dev
```

Buka http://localhost:8000.

## Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Orang tua | `demo@gizitumbuh.test` | `demo12345` |
| Admin | sesuai `ADMIN_EMAIL` di `.env` | sesuai `ADMIN_PASSWORD` di `.env` |

Akun demo berisi **Nadia** (tren normal) dan **Rafi** (panjang badan melambat sampai melewati −2 SD). Semua data dummy.

## Struktur folder

```
app/
  Enums/                       Sex, Indicator, DisplayIndicator, MeasurementPosition,
                               NutritionCategory, Severity, ArticleTopic, ArticleStatus, Role
  Services/Anthropometry/
    AgeCalculator.php          umur (hari, bulan penuh), koreksi 0,7 cm
    ZScoreCalculator.php       rumus LMS + restricted z-score + interpolasi (kode murni)
    NutritionClassifier.php    z-score -> kategori, ambang dari config/anthropometry.php
    GrowthReferenceRepository  satu-satunya akses tabel acuan, di-cache
    AssessmentService.php      orkestrasi input -> AssessmentResult (DTO readonly)
    GrowthChartBuilder.php     data grafik untuk Chart.js
  Services/ArticleRecommender.php   aturan pemilihan artikel (docs/CONTENT.md)
  Http/Controllers/            tipis: Form Request -> service -> view
  Http/Requests/               semua validasi input
  Policies/ChildPolicy.php     kepemilikan data anak
config/anthropometry.php       ambang kategori dan batas flag WHO
database/data/                 CSV WHO (730 baris) + isi artikel Markdown
resources/views/components/    komponen Blade (result-card, zscore-scale, input, ...)
resources/svg/lucide/          ikon Lucide yang dipakai saja
docs/                          PRD, ZSCORE, DATABASE, DESIGN, CONTENT, ROADMAP, DEPLOYMENT
```

## Arsitektur perhitungan

```
Form Request (validasi + normalisasi koma)
   └─> AssessmentService::assess(AssessmentInput)
         1. AgeCalculator          umur hari & bulan penuh; tolak jika > 60 bulan
         2. AgeCalculator          koreksi panjang/tinggi ±0,7 cm sesuai umur & posisi
         3. GrowthReferenceRepository  L, M, S dari tabel WHO (interpolasi 0,5 cm untuk BB/PB-TB)
         4. ZScoreCalculator       z = ((y/M)^L − 1) / (L·S), restricted jika |z| > 3, bulat 2 desimal
         5. Cek flag WHO           nilai tidak wajar ditolak (tidak disimpan)
         6. NutritionClassifier    kategori Permenkes 2/2020
         7. Severity::worst        tingkat keseluruhan
   └─> AssessmentResult (DTO readonly)
         ├─ cek tamu: ditampilkan saja
         └─ pengukuran: disimpan sebagai snapshot di tabel measurements
```

Logika yang sama dipakai cek tamu dan simpan pengukuran, jadi tidak ada duplikasi. Rincian lengkap dan 10 kasus uji ada di [`docs/ZSCORE.md`](docs/ZSCORE.md).

**Kenapa z-score disimpan?** Riwayat menjadi snapshot hasil saat diukur, halaman riwayat dan grafik lebih cepat, dan tabel acuan tidak berubah.

## Sumber data dan verifikasi

Tabel acuan `database/data/who_growth_references.csv` (730 baris: `wfa` 122, `lhfa` 124, `wfl` 262, `wfh` 222) dikonversi dari paket open-source **pygrowup 0.8.2** (BSD, © UNICEF) yang menyalin tabel resmi **WHO Child Growth Standards**. Lihat [`database/data/README.md`](database/data/README.md).

Hasil verifikasi manual terhadap https://www.who.int/tools/child-growth-standards/standards:

| Baris | Nilai di CSV | Nilai di situs WHO | Cocok? |
| --- | --- | --- | --- |
| `wfa,male,any,18` | L 0,0211 · M 10,9385 · S 0,11119 | _(diisi tim)_ | _(diisi tim)_ |
| `lhfa,male,length,24` / `height,24` | M 87,8161 / 87,1161 | _(diisi tim)_ | _(diisi tim)_ |
| `wfl,male,length,54` | M 4,2693 | _(diisi tim)_ | _(diisi tim)_ |
| `wfh,female,height,100` | M 15,2246 | _(diisi tim)_ | _(diisi tim)_ |
| _(baris acak)_ | | | |

Sumber artikel: WHO, Kemenkes RI, dan Permenkes No. 2 Tahun 2020. Setiap artikel mencantumkan sumbernya.

## Menjalankan test

```bash
php artisan test                 # semua test (95 test)
php artisan test --filter=ZScore # kasus uji T1–T10 saja
./vendor/bin/pint --test         # cek format kode
```

Test penting:

- `tests/Unit/ZScoreCalculatorTest.php`: kasus T1–T10 dari `docs/ZSCORE.md` (toleransi 0,01).
- `tests/Unit/NutritionClassifierTest.php`: setiap batas kategori, termasuk tepat −3, −2, +1, +2, +3.
- `tests/Feature/AssessmentServiceTest.php`: alur lengkap + kasus tepi (61 bulan, tanggal terbalik, di luar rentang tabel, flag WHO).
- `tests/Feature/ChildAuthorizationTest.php`: user B mendapat 403 untuk anak user A, scoped binding pengukuran, tanpa N+1.
- `tests/Feature/AdminAccessTest.php`, `GuestCheckTest.php`, `AuthTest.php`, `ArticleRecommenderTest.php`, `PublicPagesTest.php`.

## Deploy

Lihat [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md). Update berikutnya: unggah `public/build` dari laptop, lalu jalankan `bash deploy.sh` di server.

## Tim

| Nama | Peran |
| --- | --- |
| Erlangga Haryo Pangestu | Core logic (perhitungan, data WHO, grafik) |
| Ibni Atha Fauzi | Backend app (auth, data anak, admin, deploy) |
| Kurniawan | UI dan konten |
