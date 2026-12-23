# DESIGN.md: Design System GiziTumbuh

Dibuat dengan skill `ui-ux-pro-max:design-system` (arsitektur token tiga lapis: primitive → semantic → component). Rekomendasi otomatis skill itu (pink, Comic Neue, claymorphism) **sengaja tidak dipakai** karena tidak sesuai identitas logo dan terlalu kekanak-kanakan untuk alat kesehatan yang dipakai orang tua. Yang diambil dari skill ini: struktur token, spesifikasi state, checklist aksesibilitas, dan pedoman Tailwind untuk Laravel.

File token siap pakai: `design/app.css`. Salin isinya ke `resources/css/app.css`.

---

## 1. Karakter visual

**Kata kunci:** tenang, bisa dipercaya, hangat, jelas.
Bayangkan buku KIA yang dirancang ulang dengan rapi, bukan aplikasi startup.

Prinsip:
1. **Data dulu, dekorasi belakangan.** Angka hasil, kategori, dan langkah berikutnya selalu menjadi elemen paling menonjol di halaman.
2. **Satu aksi utama per layar.** Hanya satu tombol utama berwarna penuh di setiap tampilan.
3. **Status tidak pernah hanya dibedakan lewat warna.** Selalu ada label teks dan ikon.
4. **Ramah orang awam.** Istilah teknis (z-score, SD) selalu disertai penjelasan.

### Anti "AI slop": dilarang

- Gradien ungu/biru, glassmorphism, blob blur, glow, atau neon.
- Emoji sebagai ikon. Gunakan ikon SVG Lucide.
- Hero generik "Revolusi kesehatan dengan AI" atau ikon sparkle ✨.
- Foto stok bayi tersenyum yang tidak relevan. Lebih baik ilustrasi sederhana dari bentuk daun di logo, atau tanpa gambar.
- Kartu fitur 3 kolom dengan ikon di lingkaran warna-warni yang isinya kosong.
- Teks lorem ipsum atau copy bahasa Inggris. Semua copy ditulis nyata dalam Bahasa Indonesia.
- Bayangan tebal dan rounded berlebihan (lebih dari 16 px pada kartu).
- Animasi masuk di setiap elemen.

---

## 2. Warna

Diambil langsung dari logo: **hijau hutan** `#0F582B` (tulisan "Gizi"), **hijau daun** `#549C16` (tulisan "Tumbuh"), dan **oranye matahari** `#FD8928`.

### 2.1 Primitive

| Token | Hex | Catatan |
| --- | --- | --- |
| `forest-50` | `#EEF7F0` | latar lembut |
| `forest-100` | `#D5EBDA` | |
| `forest-200` | `#ABD6B5` | |
| `forest-300` | `#7DBD8C` | |
| `forest-400` | `#4E9F63` | |
| `forest-500` | `#2E8445` | |
| `forest-600` | `#1F6C36` | hover primer |
| `forest-700` | `#0F582B` | **warna logo, primer** |
| `forest-800` | `#0C4522` | aktif/pressed |
| `forest-900` | `#08311A` | |
| `leaf-50` | `#F3F9EA` | |
| `leaf-100` | `#E2F1CC` | |
| `leaf-300` | `#A3D164` | |
| `leaf-500` | `#549C16` | **warna logo**, hanya untuk aksen dan grafik, **bukan teks kecil** (kontras 3,4:1) |
| `leaf-600` | `#437D12` | versi teks (kontras 5,0:1) |
| `sun-50` | `#FFF6EC` | |
| `sun-100` | `#FFE8CC` | |
| `sun-400` | `#FD9A33` | |
| `sun-500` | `#FD8928` | **warna logo**, hanya untuk aksen dekoratif (garis, titik, highlight) |
| `sun-700` | `#B3550B` | versi teks oranye (kontras 5,0:1) |
| `ink-0` | `#FFFFFF` | |
| `ink-25` | `#FAFBF8` | latar halaman (putih sedikit hangat) |
| `ink-50` | `#F3F5F0` | latar section alternatif |
| `ink-100` | `#E6EAE2` | border lembut |
| `ink-200` | `#D3D9CE` | border input |
| `ink-400` | `#8A9583` | placeholder, ikon nonaktif |
| `ink-500` | `#66715F` | teks sekunder (4,9:1) |
| `ink-600` | `#4D5747` | teks tersier tebal |
| `ink-800` | `#262C23` | |
| `ink-900` | `#171B15` | teks utama (16,8:1) |

### 2.2 Warna status (tidak boleh dipakai untuk hal lain)

| Tingkat | Label UI | Teks | Latar | Border | Ikon Lucide |
| --- | --- | --- | --- | --- | --- |
| `normal` | Sesuai standar | `#1F6C36` | `#EEF7F0` | `#ABD6B5` | `circle-check` |
| `attention` | Perlu perhatian | `#8A5A00` | `#FFF7E0` | `#F2C94C` | `triangle-alert` |
| `referral` | Perlu dirujuk | `#B42318` | `#FEF3F2` | `#FDA29B` | `octagon-alert` |

Semua pasangan teks dan latar di atas memenuhi kontras ≥ 5,5:1.

**Aturan penting:** oranye matahari (`sun-500`) **tidak boleh** dipakai sebagai warna peringatan, karena pengguna akan mengira hasilnya "perlu perhatian". Kuning status (`#8A5A00`/`#F2C94C`) sengaja dibuat berbeda dari oranye brand.

### 2.3 Semantic

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `background` | `ink-25` | latar halaman |
| `surface` | `ink-0` | kartu, form |
| `surface-muted` | `ink-50` | section selang-seling |
| `foreground` | `ink-900` | teks utama |
| `muted-foreground` | `ink-500` | teks bantu |
| `border` | `ink-100` | garis pemisah |
| `input-border` | `ink-200` | border input |
| `primary` | `forest-700` | tombol utama, link |
| `primary-hover` | `forest-600` | |
| `primary-active` | `forest-800` | |
| `primary-foreground` | `ink-0` | teks di atas primer (8,6:1) |
| `primary-soft` | `forest-50` | latar badge/highlight |
| `accent` | `sun-500` | dekorasi |
| `ring` | `forest-500` | fokus keyboard |
| `destructive` | `#B42318` | hapus |

Dark mode **tidak** dibuat di versi lomba, karena tidak menambah nilai dan menggandakan pekerjaan QA.

---

## 3. Tipografi

**Font: Plus Jakarta Sans.** Font ini dibuat oleh desainer Indonesia untuk identitas kota Jakarta, jadi relevan dengan konteks lokal. Huruf geometrisnya yang sedikit membulat juga selaras dengan wordmark logo, tetapi tetap serius dan mudah dibaca. Bisa jadi poin cerita yang bagus di presentasi.

- Dimuat dari `fonts.bunny.net` (sudah dipakai Laravel secara bawaan), weight 400, 500, 600, 700.
- Angka hasil memakai `font-variant-numeric: tabular-nums` (`tabular-nums` di Tailwind).

| Token | Ukuran / line-height | Weight | Pemakaian |
| --- | --- | --- | --- |
| `display` | 40/48 (mobile 32/40) | 700 | judul beranda, maksimal 1 per halaman |
| `h1` | 30/38 (mobile 26/34) | 700 | judul halaman |
| `h2` | 22/30 | 600 | judul section |
| `h3` | 18/26 | 600 | judul kartu |
| `body` | 16/26 | 400 | teks utama, **minimum 16 px** di mobile |
| `small` | 14/22 | 500 | label, meta |
| `caption` | 12/18 | 500 | catatan grafik, sumber |
| `stat` | 36/40 | 700 tabular | angka z-score atau umur di kartu hasil |

Panjang baris artikel maksimal 68 karakter (`max-w-prose`).

---

## 4. Spasi, radius, bayangan

- Skala spasi kelipatan 4 px (bawaan Tailwind). Jarak antar-section: 64 px desktop, 40 px mobile.
- Container: `max-w-6xl` (1152 px), padding samping 16/24/32 px.
- Radius: `sm` 6 px (badge), `md` 10 px (input, tombol), `lg` 14 px (kartu). Tidak lebih dari itu.
- Bayangan: `shadow-card` = `0 1px 2px rgb(23 27 21 / 0.06), 0 1px 1px rgb(23 27 21 / 0.04)`. Kartu dibedakan terutama lewat border `ink-100`, bukan bayangan.

## 5. Ikon dan ilustrasi

- **Lucide** (SVG inline lewat komponen Blade `<x-icon name="..." />`, file SVG di `resources/svg/lucide/`). Stroke 1,75, ukuran 20 px (16 px di badge).
- Ilustrasi: pakai motif daun dan busur matahari dari logo sebagai ornamen tipis (garis `leaf-300`/`sun-400`, opacity rendah) di pojok hero. Jangan gunakan ilustrasi orang 3D.

## 6. Motion

- Transisi warna 150 ms `ease-in-out`, transform 200 ms `ease-out`.
- Satu animasi bermakna saja: penanda posisi anak bergeser ke nilainya di skala hasil (300 ms).
- Hormati `prefers-reduced-motion`: matikan semua transform.

---

## 7. Komponen (component tokens + state)

Semua komponen dibuat sebagai **Blade component** di `resources/views/components/`.

### Button `<x-button variant="primary|secondary|ghost|danger" size="md|lg">`

| Properti | Default | Hover | Active | Focus | Disabled |
| --- | --- | --- | --- | --- | --- |
| primary bg | `primary` | `primary-hover` | `primary-active` | ring 2 px `ring` offset 2 px | `ink-100`, teks `ink-400` |
| secondary | border `ink-200`, bg `surface`, teks `foreground` | bg `ink-50` | bg `ink-100` | sama | opacity 50% |
| danger | bg `destructive`, teks putih | lebih gelap 8% | | | |

Tinggi 44 px (md) atau 52 px (lg), padding-x 20 px, radius `md`, weight 600. Saat loading tombol dinonaktifkan dan menampilkan spinner (Alpine) agar tidak terjadi double submit. Semua elemen yang bisa diklik memakai `cursor-pointer`.

### Input `<x-input>`, `<x-select>`, `<x-radio-cards>`

- Label selalu terlihat di atas input. **Placeholder bukan pengganti label.**
- Tinggi 48 px, border `input-border`, radius `md`, fokus: border `primary` + ring.
- Satuan ditampilkan di dalam input (suffix "kg" / "cm").
- Error: border `#B42318`, pesan di bawah input diawali ikon, `aria-describedby` terhubung ke pesan.
- Nilai yang sudah diisi **tetap ada** setelah validasi gagal (`old()`).
- Jenis kelamin dan posisi ukur memakai **radio card** besar (mudah diklik di HP), bukan dropdown.
- Input angka: `inputmode="decimal"`, terima koma maupun titik (normalisasi di Form Request).

### Card `<x-card>`
Background `surface`, border `ink-100`, radius `lg`, padding 24 px (mobile 20 px).

### Status badge `<x-status-badge :severity="...">`
Pill radius `sm`, ikon 16 px + label, warna sesuai tabel 2.2.

### Result card `<x-result-card>`: komponen terpenting

```
┌──────────────────────────────────────────────────────┐
│ [badge Perlu perhatian]                              │
│ Rafi · 1 tahun 6 bulan · diukur 15 Des 2026          │
│                                                      │
│ ┌─ PB/U ───────────┐ ┌─ BB/U ──────────┐ ┌─ BB/PB ─┐ │
│ │ Pendek            │ │ Berat badan     │ │ Gizi    │ │
│ │ −2,32 SD          │ │ kurang −2,26 SD │ │ baik    │ │
│ │ [skala −3..+3 ▲]  │ │ [skala ▲]       │ │ −1,63 SD│ │
│ └───────────────────┘ └─────────────────┘ └─────────┘ │
│                                                      │
│ Langkah berikutnya: Konsultasikan dengan kader...    │
│ ⓘ Hasil ini skrining edukatif, bukan diagnosis.      │
└──────────────────────────────────────────────────────┘
```

- Setiap indeks punya **skala horizontal −3 sampai +3** dengan zona berwarna (merah, kuning, hijau, kuning, merah sesuai indeks) dan penanda segitiga di posisi anak. Di bawahnya ada label kategori dalam teks. Visual ini menggantikan "angka SD" yang membingungkan bagi orang awam.
- Urutan kartu: indeks dengan tingkat terberat ditampilkan pertama.
- Tooltip/disclosure "Apa artinya?" berisi penjelasan 1–2 kalimat.

### Grafik pertumbuhan (Chart.js)

- Garis SD: 0 SD `forest-700` 2 px; ±2 SD `#C98A00` 1,5 px putus-putus; ±3 SD `#B42318` 1,5 px putus-putus.
- Area di bawah −2 SD diisi `#FEF3F2` (opacity 0,6).
- Titik anak: lingkaran `sun-500` diameter 8 px dengan border putih 2 px, dihubungkan garis `ink-800` 1,5 px. Ini satu-satunya pemakaian oranye brand yang menonjol, karena berarti "anak Anda".
- Sumbu X: "Umur (bulan)" atau "Panjang/tinggi badan (cm)". Sumbu Y: "Berat (kg)" atau "Panjang/tinggi (cm)".
- Legenda di bawah grafik, font 12 px. Tooltip: "Umur 14 bln · 9,2 kg · −1,10 SD".
- Di bawah 640 px: tinggi 280 px, dan sediakan tombol "Lihat sebagai tabel".

### Navigasi
- Header putih, border bawah `ink-100`, tinggi 64 px: logo penuh (tinggi 36 px) di kiri; Edukasi, Cek Gizi, Tentang di tengah/kanan; tombol "Masuk" (secondary) dan "Cek sekarang" (primary).
- Mobile: hamburger dengan panel Alpine, fokus terkunci di dalam panel, tutup dengan Esc.
- Setelah login: menu "Dasbor" dan dropdown akun.

### Tabel riwayat
Baris zebra `ink-50`, angka rata kanan dan tabular, kolom status berupa badge. Di mobile berubah menjadi daftar kartu.

### Alert / flash message
Gunakan warna status, ikon, dan tombol tutup. Pesan sukses hilang otomatis dalam 5 detik, pesan error tidak.

### Empty state
Ikon daun dari logo + satu kalimat + satu tombol. Contoh: "Belum ada data anak. Tambahkan anak pertama untuk mulai memantau." [Tambah anak]

---

## 8. Halaman (wireframe ringkas)

**Beranda**
1. Hero dua kolom: kiri judul "Pantau tumbuh kembang si kecil, pahami gizinya" + subjudul 1 kalimat + CTA "Cek status gizi" + link "Pelajari cara kerjanya". Kanan: **pratinjau result card asli** dengan data contoh (bukan foto stok). Ini langsung menunjukkan produknya.
2. Strip fakta: "19,8% balita Indonesia mengalami stunting (SSGI 2024)", ditulis dengan sumbernya.
3. "Cara kerja" dalam 3 langkah bernomor: Ukur → Cek → Pahami dan bertindak.
4. Artikel pilihan (3 kartu).
5. Footer: disclaimer, sumber standar (Permenkes 2/2020, WHO), dan tim.

**Cek status gizi:** form satu kolom (maksimal lebar 560 px), dikelompokkan menjadi "Data anak" dan "Hasil pengukuran". Di samping form (desktop) atau di bawahnya (mobile) ada kotak "Cara mengukur yang benar" dengan link ke artikel.

**Hasil:** result card → "Yang bisa Anda lakukan" (1–3 artikel personal) → CTA simpan/daftar (untuk tamu).

**Dasbor:** grid kartu anak (nama, umur, badge status terakhir, tanggal ukur terakhir, tombol "Tambah pengukuran").

**Detail anak:** header (nama, umur, tombol tambah pengukuran) → result card terakhir → tab grafik → tabel riwayat → artikel personal.

**Artikel:** kolom tunggal `max-w-prose`, meta (topik, menit baca), isi, kotak "Sumber" di akhir, lalu artikel terkait.

**Admin:** layout sederhana dengan sidebar. Tidak perlu cantik, yang penting rapi dan konsisten.

---

## 9. Responsif dan aksesibilitas (checklist sebelum demo)

- [ ] Uji di lebar 360, 768, 1024, dan 1440 px. Tidak boleh ada scroll horizontal.
- [ ] Target sentuh minimal 44×44 px.
- [ ] Kontras teks ≥ 4,5:1 (warna `leaf-500` dan `sun-500` tidak dipakai untuk teks).
- [ ] Semua input punya `<label for>`, dan error terhubung lewat `aria-describedby`.
- [ ] Fokus keyboard terlihat di semua elemen interaktif. Urutan tab logis.
- [ ] Gambar logo punya `alt="GiziTumbuh"`. Ikon dekoratif diberi `aria-hidden="true"`.
- [ ] Grafik punya `aria-label` ringkas dan alternatif tabel.
- [ ] `prefers-reduced-motion` dihormati.
- [ ] Tidak ada emoji sebagai ikon.
- [ ] `<html lang="id">`.

## 10. Suara dan copy

- Sapa pengguna dengan "Anda". Kalimat pendek dan hangat, tidak menghakimi.
- Hindari "anak Anda gizi buruk!". Gunakan "Hasil menunjukkan **gizi buruk**. Segera bawa si kecil ke puskesmas untuk pemeriksaan lebih lanjut."
- Istilah teknis selalu disertai penjelasan: "z-score (seberapa jauh dari rata-rata anak seusianya)".
- Format angka Indonesia: koma desimal (8,5 kg), tanggal "15 Des 2026".

## 11. Aset

| File | Pemakaian |
| --- | --- |
| `assets/logo-full.png` (329×144, transparan) | header, footer, halaman login |
| `assets/logo-icon.png` (192×192, transparan) | ikon kecil, empty state |
| `public/images/og-image.jpg` (1200×630) | gambar pratinjau saat link dibagikan |
| `assets/favicon-32.png`, `favicon-180.png` (apple-touch), `favicon-512.png` | favicon |
| `assets/logo-original.png` | arsip, jangan dipakai langsung karena masih ada ruang kosong |

Salin ke `public/images/` dan `public/`. Logo PNG cukup untuk lomba. Jika sempat, buat versi SVG agar lebih tajam.
