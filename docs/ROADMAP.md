# Rencana Kerja 15–28 Desember 2026

**Batas keras:** pengumpulan karya dan pendaftaran batch 2 ditutup **Senin, 28 Des 2026**. Targetkan submit **Minggu, 27 Des**, bukan di hari terakhir.
**Jangan lupa:** daftar dan bayar batch 2 (Rp95.000) **minggu ini**. Jangan sampai karya selesai tetapi pendaftarannya terlewat.

## Pembagian peran (saran, silakan ditukar)

| Kode | Peran | Tanggung jawab utama | Saran |
| --- | --- | --- | --- |
| **P1** | Core logic | Seeder data WHO, `ZScoreCalculator`, klasifikasi, `AssessmentService`, unit test, grafik (data) | Erlangga |
| **P2** | Backend app | Auth, CRUD anak dan pengukuran, Policy, admin artikel dan pemetaan, feature test, deploy | Ibni |
| **P3** | UI dan konten | Design tokens, layout, komponen Blade, semua halaman publik, konten artikel, wawancara kader, proposal, video | Kurniawan |

**Aturan tim:** walaupun perannya dibagi, **setiap anggota harus bisa menjelaskan seluruh alur** (tanya jawab teknis bernilai 20%). Setiap PR di-review oleh minimal satu anggota lain, dan reviewer wajib paham isinya sebelum approve.

## Jadwal harian

| Tanggal | P1 | P2 | P3 | Hasil akhir hari |
| --- | --- | --- | --- | --- |
| Sel 15 | Baca `ZSCORE.md`, verifikasi 5 baris CSV ke situs WHO | Buat repo publik, `laravel new`, push, **deploy halaman kosong ke Hostinger** | Pasang `design/app.css`, font, layout dasar, header/footer | Repo + URL live sudah jalan |
| Rab 16 | Migrasi `growth_references` + seeder + test jumlah baris | Auth manual (daftar/masuk/keluar) + rate limit + test | Komponen: button, input, radio-card, card, badge, icon | Login jalan di live |
| Kam 17 | `ZScoreCalculator` + 10 kasus uji lulus | Migrasi + model + Policy `children`, CRUD anak + test akses | Beranda (hero dengan pratinjau result card) | Semua kasus uji hijau |
| Jum 18 | `NutritionClassifier` + config ambang + `AssessmentService` | Migrasi `measurements` + simpan pengukuran via service | Halaman form cek + halaman hasil (data statis dulu) | Alur cek tamu end-to-end |
| Sab 19 | Endpoint/data grafik + Chart.js 3 tab | Dasbor + detail anak + riwayat | Wawancara 2–3 kader/bidan + kuesioner online | Alur orang tua end-to-end |
| Min 20 | Logika pemilihan artikel personal (`CONTENT.md`) | Migrasi artikel + sumber + pemetaan, halaman artikel publik | Draf/periksa 9 artikel, halaman Tentang & Metodologi | Edukasi personal tampil |
| Sen 21 | Bug fix + test tambahan kasus tepi | Panel admin artikel + pemetaan, `DemoSeeder` | Responsif 360/768/1280, empty state, flash message | Deploy penuh ke live |
| **Sel 22** | **FEATURE FREEZE MVP.** Semua anggota menguji skenario demo di server live dan mencatat bug di GitHub Issues | | | MVP stabil di live |
| Rab 23 | Fix bug | Fix bug, cek keamanan (checklist di `CLAUDE.md`) | Polesan UI dan aksesibilitas (checklist `DESIGN.md`) | Nol bug kritis |
| Kam 24 | P1 opsional: kuis **atau** ekspor PDF, pilih **satu** saja dan hanya jika 23 Des bersih | | Mulai proposal (bab 1–3) | |
| Jum 25 | README final + data verifikasi | Rapikan repo, `.env.example`, petunjuk instalasi diuji di laptop anggota lain | Proposal (bab 4–6) + screenshot | README teruji |
| Sab 26 | Uji ulang semua di live | Backup DB live | Rekam **video demo cadangan** (unggah ke YouTube, unlisted) | Proposal PDF + video siap |
| Min 27 | **SUBMIT**: proposal PDF, link live, link repo publik. Tes semua link dari perangkat lain dalam mode incognito | | | Terkirim |
| Sen 28 | Buffer darurat saja. **Kode tidak boleh diubah setelah deadline** (aturan lomba) | | | |

## Setelah submit (persiapan final 10 Jan 2027)

- 5 Jan: pengumuman finalis. 9 Jan: technical meeting.
- Latihan presentasi 10 menit (3 menit masalah dan solusi, 5 menit demo live, 2 menit arsitektur dan pengembangan) minimal 3 kali, ditambah simulasi 15 pertanyaan juri.
- Pertanyaan yang hampir pasti muncul: "Dari mana data acuannya?", "Bagaimana kalian memastikan hitungannya benar?", "Kenapa z-score disimpan?", "Bagaimana mencegah orang lain melihat data anak saya?", "Apa bedanya dengan aplikasi lain?"

## Alur Git

1. `main` selalu bisa di-deploy. Tidak boleh push langsung ke `main`.
2. Branch per fitur: `feat/zscore-calculator`, `feat/child-crud`, `fix/chart-mobile`.
3. Commit kecil dengan format Conventional Commits, misalnya `feat(zscore): add restricted z-score for weight indices` atau `test(zscore): cover WHO flag limits`.
4. Buka Pull Request, minta review satu anggota, pastikan test lulus, lalu squash merge.
5. Jangan commit `.env`, `vendor/`, `node_modules/`, atau dump database berisi data asli.
