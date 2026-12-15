# PRD: GiziTumbuh

**Tagline:** Nutrisi Hari Ini, Masa Depan Lebih Baik
**Versi:** 1.0 (lomba IT Competition 2026, cabang Web Development, subtema Kesehatan)
**Tim:** Erlangga Haryo Pangestu, Ibni Atha Fauzi, Kurniawan
**Deadline pengumpulan:** 28 Desember 2026 · **Final:** 10 Januari 2027 (Zoom, 10 menit demo + 5 menit tanya jawab)

---

## 1. Ringkasan

GiziTumbuh adalah web yang membantu orang tua **mengecek status gizi anak usia 0–60 bulan** dari berat badan, panjang/tinggi badan, dan umur. Perhitungannya memakai standar resmi Permenkes No. 2 Tahun 2020 (WHO Child Growth Standards). Setelah hasil keluar, sistem langsung menampilkan **materi edukasi yang sesuai dengan kondisi anak tersebut**.

Edukasi dipicu oleh hasil pengukuran, bukan sekadar kumpulan artikel. Inilah pembeda utama GiziTumbuh.

**Posisi produk:** alat bantu skrining dan edukasi, **bukan alat diagnosis**.

## 2. Masalah dan urgensi

- Prevalensi stunting nasional **19,8%** pada 2024 (turun dari 21,5% pada 2023). Targetnya **14,2%** pada 2029. Jawa Barat memiliki jumlah balita stunting terbanyak, yaitu 638.000 anak. Sumber: [Kemenkes BKPK, SSGI 2024](https://www.badankebijakan.kemkes.go.id/ssgi-2024).
- Dampak stunting antara lain kemampuan kognitif dan prestasi belajar yang lebih rendah serta produktivitas yang berkurang. Periode terpenting adalah 1000 hari pertama kehidupan. Sumber: [WHO, Stunting in a nutshell](https://www.who.int/news/item/19-11-2015-stunting-in-a-nutshell).
- Asumsi masalah yang **wajib divalidasi tim** lewat wawancara 2–3 kader posyandu atau bidan dan kuesioner ke 15–30 orang tua:
  1. Orang tua baru tahu status gizi anak saat ke posyandu, sekitar sebulan sekali.
  2. Grafik di Buku KIA sulit dibaca oleh orang awam.
  3. Informasi gizi di internet bersifat umum dan tidak sesuai kondisi anak.

## 3. Tujuan dan indikator keberhasilan (versi lomba)

| Tujuan | Indikator |
| --- | --- |
| Perhitungan akurat | 100% kasus uji di `docs/ZSCORE.md` lulus |
| Alur inti tanpa error | Skenario demo (bagian 9) berjalan di server live tanpa error |
| Cepat dipakai | Cek tanpa akun selesai dalam < 1 menit, maksimal 6 field |
| Responsif | Semua halaman rapi di lebar 360, 768, dan 1280 px |
| Aman | Orang tua tidak bisa mengakses data anak milik akun lain (ada test-nya) |

## 4. Pengguna

| Peran | Deskripsi | Akses |
| --- | --- | --- |
| Tamu | Pengunjung tanpa akun | Cek status gizi sekali jalan (tidak disimpan), membaca artikel |
| Orang tua (`parent`) | Ayah, ibu, atau pengasuh anak 0–60 bulan | Semua akses tamu + kelola data anak, riwayat pengukuran, grafik |
| Admin (`admin`) | Anggota tim, kelak tenaga gizi | Kelola artikel, sumber rujukan, dan pemetaan kategori ke artikel |

**Di luar scope v1:** akun kader/puskesmas, data per wilayah, notifikasi, aplikasi mobile.

## 5. Fitur

### MVP (wajib, P0)

**F1. Cek status gizi (tamu dan orang tua)**
- Input: jenis kelamin, tanggal lahir, tanggal ukur (bawaan hari ini), berat (kg), panjang/tinggi (cm), posisi ukur (berbaring/berdiri, bawaan otomatis sesuai umur).
- Output: umur (tahun, bulan, hari), z-score dan kategori untuk BB/U, PB-TB/U, dan BB/PB-TB, tingkat keseluruhan (Sesuai standar / Perlu perhatian / Perlu dirujuk), serta pesan tindak lanjut.
- Detail logika ada di `docs/ZSCORE.md`.
- Tamu: hasil tidak disimpan. Ada CTA "Simpan dan pantau perkembangan, daftar gratis".
- Rate limit cek tamu: 30 kali per menit per IP.

**F2. Edukasi personal**
- Di halaman hasil, tampilkan 1–3 artikel yang dipetakan ke kategori hasil. Prioritas: tingkat terberat dulu.
- Jika semua normal, tampilkan artikel pemeliharaan (MPASI, protein hewani, jadwal timbang).
- Setiap artikel menampilkan daftar sumber rujukan.

**F3. Akun orang tua**
- Daftar, masuk, dan keluar (email + password). Lupa password **tidak** termasuk MVP.
- Rate limit login: 5 percobaan per menit per kombinasi email dan IP.

**F4. Data anak**
- CRUD anak: nama panggilan, jenis kelamin, tanggal lahir.
- Satu akun boleh punya banyak anak.
- Authorization lewat Policy: hanya pemilik yang bisa melihat, mengubah, atau menghapus.

**F5. Riwayat pengukuran**
- Tambah pengukuran untuk anak, z-score dihitung dan disimpan saat itu.
- Satu pengukuran per anak per tanggal.
- Tabel riwayat (terbaru di atas) dan hapus pengukuran (dengan konfirmasi).

**F6. Grafik pertumbuhan**
- Tiga tab: BB/U, PB-TB/U, BB/PB-TB.
- Garis −3, −2, 0, +2, +3 SD dari tabel acuan, ditambah titik-titik pengukuran anak.
- Area di bawah −2 SD diberi warna peringatan lembut.
- Di layar kecil, sediakan tabel alternatif yang bisa dibuka.

**F7. Artikel edukasi (publik)**
- Daftar artikel dengan filter topik dan halaman detail.
- Konten ditulis dalam Markdown, dirender aman (HTML mentah dimatikan).

**F8. Panel admin**
- CRUD artikel (draf/terbit) dan sumber rujukannya.
- Kelola pemetaan kategori ke artikel (indeks + kode kategori → artikel, beserta urutannya).

**F9. Halaman "Tentang & Metodologi"**
- Sumber data, rumus singkat, tabel kategori, disclaimer, dan tim.

**F10. Disclaimer dan rujukan**
- Setiap halaman hasil memuat disclaimer dan anjuran ke posyandu atau puskesmas jika hasilnya tidak normal.

### Nice-to-have (P1, hanya setelah MVP stabil di server live)

1. Kuis 3–5 soal di akhir artikel, skor tampil langsung tanpa disimpan.
2. Ekspor hasil pengukuran ke PDF.
3. Ide menu MPASI dengan nilai gizi dari TKPI.
4. Lupa password lewat email.

## 6. Halaman dan route

| Route | Nama | Akses |
| --- | --- | --- |
| `GET /` | Beranda | publik |
| `GET /cek`, `POST /cek` | Cek status gizi tamu | publik |
| `GET /edukasi`, `GET /edukasi/{slug}` | Artikel | publik |
| `GET /tentang` | Tentang & metodologi | publik |
| `GET/POST /daftar`, `GET/POST /masuk`, `POST /keluar` | Autentikasi | tamu / login |
| `GET /dasbor` | Daftar anak + status terakhir | parent |
| `resource /anak` | CRUD anak | parent, pemilik |
| `GET /anak/{child}` | Detail anak: hasil terakhir, grafik, riwayat, artikel | parent, pemilik |
| `POST /anak/{child}/pengukuran`, `DELETE /anak/{child}/pengukuran/{measurement}` | Pengukuran | parent, pemilik |
| `resource /admin/artikel`, `GET/POST /admin/pemetaan` | Admin | admin |

## 7. Kebutuhan non-fungsional

- **Keamanan:** CSRF bawaan Laravel, password di-hash (bawaan), validasi semua input lewat Form Request, authorization lewat Policy/Gate, tidak ada `{!! !!}` untuk input pengguna, Markdown dirender tanpa HTML mentah, `APP_DEBUG=false` di production, rate limit login dan cek tamu.
- **Privasi:** data anak hanya terlihat oleh pemiliknya. Demo memakai data dummy. Halaman tentang menjelaskan data apa saja yang disimpan.
- **Performa:** tabel acuan di-cache. Halaman detail anak maksimal 5 query (eager loading, tanpa N+1).
- **Aksesibilitas:** kontras minimal 4,5:1, label pada semua input, fokus keyboard terlihat, status tidak hanya dibedakan lewat warna (selalu ada label dan ikon).
- **Bahasa:** seluruh UI dalam Bahasa Indonesia yang ramah awam. Kode memakai Bahasa Inggris.

## 8. Teknologi

Laravel 13 (PHP 8.3+), MySQL 8, Blade + Tailwind CSS v4 + Alpine.js, Vite, Chart.js. Test memakai Pest/PHPUnit bawaan Laravel. Deploy ke Hostinger. Detail ada di `CLAUDE.md` dan `docs/DEPLOYMENT.md`.

## 9. Skenario demo final (≤ 3 menit dari 10 menit)

1. Buka beranda, lalu klik "Cek status gizi" sebagai tamu.
2. Isi data anak laki-laki usia 18 bulan, PB 76 cm, BB 8,5 kg. Hasil: **Pendek** dan **Berat badan kurang**, tingkat "Perlu perhatian", artikel stunting dan protein hewani muncul.
3. Daftar akun, lalu buka anak demo yang sudah punya 6 bulan riwayat. Tunjukkan grafik TB/U yang memperlihatkan titik anak menurun mendekati −2 SD.
4. Masuk sebagai admin, ubah pemetaan kategori ke artikel, lalu tunjukkan hasilnya berubah.
5. Buka halaman metodologi dan unit test yang lulus. Ini bekal kuat untuk sesi tanya jawab.

## 10. Risiko

| Risiko | Mitigasi |
| --- | --- |
| Salah hitung atau salah ambang | Test wajib sesuai `docs/ZSCORE.md`, ambang di config |
| Waktu habis | Fitur dikunci 22 Des, P1 hanya jika MVP stabil |
| Server live error saat final | Deploy sejak hari pertama, uji di live setiap hari, siapkan video demo cadangan |
| Pertanyaan juri soal kode | Setiap anggota memahami seluruh alur, bukan hanya bagiannya sendiri |
| Klaim medis | Disclaimer + rujukan, bahasa "skrining", bukan "diagnosis" |

## 11. Potensi pengembangan (untuk proposal)

Akun kader posyandu dengan rekap per wilayah, integrasi jadwal posyandu, notifikasi WhatsApp, PWA offline untuk daerah sinyal lemah, IMT/U dan lingkar kepala, serta kolaborasi dengan puskesmas untuk validasi konten.
