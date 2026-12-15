# Paket awal GiziTumbuh

Folder ini berisi semua dokumen yang dibutuhkan Claude Code untuk membangun GiziTumbuh.

## Cara pakai

1. Buat repo **publik** di GitHub, lalu buat project Laravel 13: `laravel new gizitumbuh` (pilih tanpa starter kit, database MySQL, test runner bawaan).
2. Salin isi folder ini ke root repo:

   | Dari paket ini | Ke repo |
   | --- | --- |
   | `CLAUDE.md` | `CLAUDE.md` |
   | `docs/` | `docs/` |
   | `design/app.css` | `design/app.css` (nanti Claude Code menyalinnya ke `resources/css/app.css`) |
   | `database/data/` | `database/data/` |
   | `assets/logo-full.png`, `assets/logo-icon.png` | `public/images/` |
   | `assets/favicon-*.png` | `public/` |

3. Commit: `chore: add project docs, design tokens, WHO reference data`.
4. Buka Claude Code di folder repo, lalu mulai dengan prompt:

   > Baca CLAUDE.md dan semua file di docs/. Kerjakan langkah 1 dari "Urutan implementasi" di branch baru. Jelaskan rencanamu dulu sebelum menulis kode.

5. Kerjakan satu langkah per branch/PR sesuai `docs/ROADMAP.md`. Setelah setiap langkah, **baca dan pahami kodenya**, karena juri akan bertanya.

## Isi paket

| File | Isi |
| --- | --- |
| `CLAUDE.md` | Aturan kerja untuk Claude Code: stack, arsitektur, keamanan, test, urutan kerja |
| `docs/PRD.md` | Kebutuhan produk: masalah, pengguna, fitur, route, skenario demo |
| `docs/ZSCORE.md` | Rumus z-score WHO, kategori Permenkes 2/2020, 10 kasus uji |
| `docs/DATABASE.md` | ERD, tabel, constraint, seeder |
| `docs/DESIGN.md` | Design system dari warna logo, komponen, wireframe, checklist aksesibilitas |
| `design/app.css` | Token Tailwind v4 siap pakai |
| `docs/CONTENT.md` | 9 artikel edukasi + sumber + pemetaan ke kategori |
| `docs/ROADMAP.md` | Jadwal harian 15–28 Des, pembagian peran, alur Git |
| `docs/DEPLOYMENT.md` | Langkah deploy ke Hostinger |
| `database/data/who_growth_references.csv` | 730 baris tabel acuan WHO (wajib diverifikasi, lihat README di folder itu) |
| `assets/` | Logo yang sudah dipotong, ikon, dan favicon |

## Tiga hal yang harus dikerjakan manusia, bukan Claude Code

1. **Verifikasi 5 baris data WHO** (`database/data/README.md`).
2. **Wawancara 2–3 kader/bidan** untuk memvalidasi masalah (`docs/PRD.md` §2).
3. **Periksa setiap artikel** terhadap sumbernya sebelum 26 Des (`docs/CONTENT.md`).
