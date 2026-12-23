# CLAUDE.md: GiziTumbuh

Web skrining status gizi balita (0–60 bulan) dan edukasi gizi personal untuk orang tua. Dibuat untuk lomba Web Development IT Competition 2026 oleh tim 3 mahasiswa TRPL. **Deadline kode: 27 Des 2026. Setelah itu kode tidak boleh diubah.**

## Baca dulu sebelum mengerjakan apa pun

| File | Isi | Kapan dibaca |
| --- | --- | --- |
| `docs/PRD.md` | Fitur, route, scope MVP vs nice-to-have | Selalu |
| `docs/ZSCORE.md` | **Sumber kebenaran** rumus, kategori, dan kasus uji | Sebelum menyentuh logika perhitungan |
| `docs/DATABASE.md` | Skema, constraint, seeder | Sebelum membuat migrasi atau model |
| `docs/DESIGN.md` + `design/app.css` | Token, komponen, dan aturan anti AI slop | Sebelum membuat atau mengubah view |
| `docs/CONTENT.md` | Artikel, sumber, dan pemetaan kategori | Saat membuat seeder artikel atau logika rekomendasi |
| `docs/ROADMAP.md` | Urutan kerja dan alur Git | Saat merencanakan task |
| `docs/DEPLOYMENT.md` | Deploy Hostinger | Saat menyentuh konfigurasi production |

Jika permintaan pengguna bertentangan dengan dokumen ini, **tanyakan dulu**. Jika logika berubah, perbarui `docs/ZSCORE.md` lebih dulu.

## Stack

- Laravel 13, PHP ≥ 8.4.1 (syarat `composer.lock`), MySQL 8 (SQLite in-memory untuk test)
- Blade + Tailwind CSS v4 (`@tailwindcss/vite`) + Alpine.js. **Tanpa** Livewire, Inertia, React, atau Vue.
- Chart.js untuk grafik pertumbuhan
- Test memakai runner bawaan proyek (Pest atau PHPUnit, ikuti yang sudah terpasang)
- Markdown artikel dirender dengan `Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false])`
- Auth ditulis manual dengan `Auth` facade (tanpa starter kit), supaya setiap baris bisa dijelaskan tim saat tanya jawab juri

**Jangan menambah dependency baru tanpa alasan kuat.** Jika memang perlu, jelaskan alasannya di PR. Tim harus bisa menjelaskan setiap paket yang dipakai.

## Perintah

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed            # termasuk 730 baris data WHO
php artisan db:seed --class=DemoSeeder
composer run dev                      # server + vite (atau: php artisan serve & npm run dev)
php artisan test                      # semua test
php artisan test --filter=ZScore      # test perhitungan saja
./vendor/bin/pint                     # format kode (wajib sebelum commit)
npm run build                         # build aset production
```

## Arsitektur

```
app/
  Enums/            Sex, Indicator (wfa|lhfa|wfl|wfh), DisplayIndicator (wfa|lhfa|wflh),
                    MeasurementPosition, NutritionCategory (kode + label + severity), Severity, ArticleTopic
  Services/Anthropometry/
    GrowthReferenceRepository.php   lookup LMS + interpolasi + cache, satu-satunya yang query growth_references
    ZScoreCalculator.php            fungsi murni: rumus LMS + restricted z-score, TANPA DB
    NutritionClassifier.php         z-score -> NutritionCategory, ambang dari config/anthropometry.php
    AgeCalculator.php               umur hari/bulan penuh, aturan koreksi 0,7 cm
    AssessmentService.php           orkestrasi: input -> AssessmentResult (DTO readonly)
  Services/ArticleRecommender.php   aturan pemilihan artikel dari docs/CONTENT.md
  Http/Controllers/                 tipis: validasi (Form Request) -> service -> view
  Http/Requests/                    semua validasi input
  Policies/ChildPolicy.php          kepemilikan data anak (pengukuran ikut lewat child)
  Models/                           User, Child, Measurement, GrowthReference, Article, ArticleSource, CategoryArticle
config/anthropometry.php            ambang kategori dan batas flag WHO
database/data/who_growth_references.csv
resources/views/components/         komponen Blade sesuai DESIGN.md
resources/svg/lucide/               ikon SVG yang dipakai saja
```

Aturan:
- **Controller tidak boleh berisi logika perhitungan.** Semua logika ada di `Services/Anthropometry`.
- `ZScoreCalculator` dan `NutritionClassifier` adalah kode murni (tanpa facade dan DB), supaya mudah di-unit-test.
- `AssessmentService` dipakai oleh cek tamu **dan** simpan pengukuran. Jangan duplikasi logika.
- Gunakan PHP enum + `casts()` di model untuk kolom enum.
- Gunakan DTO `readonly class` untuk hasil assessment, bukan array asosiatif.

## Konvensi

- Kode, nama variabel, kelas, kolom DB, dan pesan commit dalam **Bahasa Inggris**. Teks UI, pesan validasi, dan konten dalam **Bahasa Indonesia**. Pasang `APP_LOCALE=id` dan buat `lang/id/validation.php`.
- URL dalam Bahasa Indonesia sesuai `PRD.md` §6 (`/cek`, `/anak`, `/edukasi`), dengan nama route berbahasa Inggris (`children.show`).
- Ikuti PSR-12 lewat Laravel Pint. `declare(strict_types=1);` di file `app/Services`.
- Angka di UI memakai format Indonesia: `number_format($z, 2, ',', '.')`. Tanggal: `->translatedFormat('j M Y')`.
- Input desimal menerima koma maupun titik. Normalisasi di `prepareForValidation()`.
- View: **jangan hardcode hex atau warna Tailwind bawaan** (`bg-green-600`). Pakai token dari `design/app.css` (`bg-primary`, `badge-attention`, `text-muted-foreground`).
- Tidak ada emoji di UI. Ikon menggunakan `<x-icon name="..."/>` (Lucide).

## Keamanan (wajib, dicek di setiap PR)

- [ ] Semua input lewat Form Request. Tidak ada `$request->all()` ke `create()`.
- [ ] `role` user **tidak** fillable dan tidak bisa diisi dari form.
- [ ] Setiap route `/anak/...` memakai `authorize` atau Policy, dan ada feature test bahwa user B mendapat **403** saat mengakses anak milik user A.
- [ ] Route pengukuran memakai scoped binding (`->scopeBindings()`), supaya pengukuran anak lain tidak bisa diakses lewat URL anak sendiri.
- [ ] Route admin memakai Gate `admin`, dengan test bahwa parent mendapat 403.
- [ ] Tidak ada `{!! !!}` kecuali untuk HTML Markdown yang sudah di-strip. Data untuk Chart.js dikirim lewat `@json` atau `Js::from`.
- [ ] Rate limit: login 5 kali per menit (email+IP), `POST /cek` 30 kali per menit per IP.
- [ ] Setelah login, panggil `session()->regenerate()`. Saat logout, panggil `invalidate()` + `regenerateToken()`.
- [ ] Tidak ada kredensial di kode. Akun admin dibuat dari `.env`.
- [ ] Query memakai Eloquent atau query builder dengan binding, tanpa string SQL hasil gabungan input.

## Testing (definisi selesai)

Sebuah fitur dianggap **selesai** hanya jika:
1. Test-nya ada dan lulus (`php artisan test`).
2. Pint bersih.
3. Sudah dicoba manual di browser, termasuk lebar 360 px.
4. Tidak ada N+1 di halaman yang disentuh.

Test wajib:
- `tests/Unit/ZScoreCalculatorTest.php`: kasus T1–T10 dan kasus tepi dari `docs/ZSCORE.md` §6 (toleransi 0,01).
- `tests/Unit/NutritionClassifierTest.php`: setiap batas kategori, termasuk nilai tepat −3, −2, +1, +2, +3.
- `tests/Feature/GrowthReferenceSeederTest.php`: 730 baris, dan bulan ke-24 punya baris `length` dan `height`.
- `tests/Feature/GuestCheckTest.php`: alur cek tamu, validasi, dan bahwa hasil tidak tersimpan.
- `tests/Feature/ChildAuthorizationTest.php`: kepemilikan data anak dan pengukuran.
- `tests/Feature/AdminAccessTest.php`.

## Urutan implementasi

Kerjakan **satu langkah per branch/PR**, mengikuti `docs/ROADMAP.md`:

1. Setup: Tailwind v4 + `design/app.css`, font Plus Jakarta Sans, layout `x-layouts.app`, header/footer, aset logo ke `public/`.
2. `growth_references`: migrasi + seeder CSV + test.
3. `AgeCalculator`, `ZScoreCalculator`, `NutritionClassifier`, `config/anthropometry.php` + unit test (T1–T10 harus hijau **sebelum** UI dibuat).
4. `AssessmentService` + cek tamu (`/cek`) + halaman hasil + komponen result card.
5. Auth manual + rate limit.
6. Anak (CRUD + Policy) dan pengukuran + dasbor + detail anak.
7. Grafik Chart.js.
8. Artikel, sumber, pemetaan, `ArticleRecommender`, seeder artikel.
9. Admin artikel + pemetaan.
10. Halaman Tentang & Metodologi, `DemoSeeder`, README.

**Fitur nice-to-have (kuis, PDF, MPASI/TKPI, lupa password) tidak boleh dikerjakan sebelum langkah 1–10 selesai dan berjalan di server live.**

## README.md (dinilai juri)

Wajib berisi: deskripsi singkat dan screenshot, fitur, tech stack beserta alasan pemilihannya, **cara instalasi lokal langkah demi langkah** (diuji di laptop anggota lain), akun demo, struktur folder, penjelasan arsitektur perhitungan, sumber data beserta hasil verifikasi (`database/data/README.md`), cara menjalankan test, link live, dan tim.

## Jangan

- Jangan mengklaim diagnosis medis di UI atau copy apa pun.
- Jangan mengarang angka, takaran gizi, atau URL sumber di artikel. Jika tidak ada sumbernya, jangan ditulis.
- Jangan mengubah `who_growth_references.csv` secara manual.
- Jangan mengubah ambang kategori tanpa memperbarui `docs/ZSCORE.md` dan test.
- Jangan membuat dark mode, i18n multi-bahasa, SPA, atau API publik. Semua itu di luar scope.
- Jangan commit `.env`, data asli anak, atau `public/build` ke `main`.
