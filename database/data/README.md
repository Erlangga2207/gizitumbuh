# Data acuan WHO: `who_growth_references.csv`

Data ini berisi parameter LMS dan garis SD dari **WHO Child Growth Standards** untuk anak 0–60 bulan. Standar ini juga dipakai oleh Permenkes No. 2 Tahun 2020.

## Kolom

| Kolom | Arti |
| --- | --- |
| `indicator` | `wfa` (BB/U), `lhfa` (PB/U atau TB/U), `wfl` (BB/PB), `wfh` (BB/TB) |
| `sex` | `male` / `female` |
| `measure` | `any` (wfa), `length` (diukur berbaring), `height` (diukur berdiri) |
| `x` | umur dalam bulan penuh (wfa, lhfa) atau panjang/tinggi dalam cm (wfl, wfh, langkah 0,5 cm) |
| `l`, `m`, `s` | parameter LMS untuk rumus z-score |
| `sd3neg` … `sd3` | nilai pada −3, −2, −1, 0, +1, +2, +3 SD (dibulatkan 1 desimal), dipakai untuk menggambar garis grafik |

Jumlah: 730 baris. Rinciannya: `wfa` 122, `lhfa` 124 (bulan ke-24 punya baris `length` dan `height`), `wfl` 262, `wfh` 222.

## Asal file

File ini dikonversi dari tabel JSON di paket open-source **pygrowup 0.8.2** (lisensi BSD, © UNICEF), yang menyalin tabel resmi WHO. Konversinya hanya mengubah format ke satu CSV, tanpa mengubah angka.

## Wajib diverifikasi tim (±15 menit)

Bandingkan minimal 5 baris dengan tabel resmi di situs WHO (https://www.who.int/tools/child-growth-standards/standards):

1. `wfa,male,any,18` → L 0,0211 · M 10,9385 · S 0,11119
2. `lhfa,male,length,24` dan `lhfa,male,height,24` → M 87,8161 dan 87,1161 (selisih 0,7 cm)
3. `wfl,male,length,54` → M 4,2693
4. `wfh,female,height,100` → M 15,2246
5. Satu baris acak pilihan kalian

Tulis hasil verifikasi di README repo, bagian "Sumber Data". Ini bukti kuat saat ditanya juri soal asal data.
