# Konten Edukasi: Daftar Artikel dan Pemetaan

Aturan konten:
- Setiap artikel ditulis dalam Bahasa Indonesia awam, 400–700 kata, dengan subjudul, poin ringkas, dan kotak "Kapan harus ke tenaga kesehatan".
- **Setiap klaim faktual harus berasal dari sumber di kolom Sumber.** Dilarang mengarang angka, takaran, atau dosis. Jika ragu, tulis lebih umum dan arahkan pembaca ke tenaga kesehatan.
- Claude Code boleh membuat draf isi artikel untuk `ArticleSeeder`, tetapi **tim wajib membaca dan memeriksa setiap artikel terhadap sumbernya** sebelum 26 Desember.
- Setiap artikel menyimpan sumbernya di tabel `article_sources`.

## Daftar artikel

| # | Slug | Judul | Topik | Poin utama | Sumber |
| --- | --- | --- | --- | --- | --- |
| A1 | `apa-itu-stunting` | Apa itu stunting dan mengapa 1000 hari pertama penting | stunting | Definisi (TB/U < −2 SD standar WHO), dampak pada kognisi dan produktivitas, jendela 1000 hari pertama, data SSGI 2024 | [WHO, Stunting in a nutshell](https://www.who.int/news/item/19-11-2015-stunting-in-a-nutshell); [Kemenkes BKPK, SSGI 2024](https://www.badankebijakan.kemkes.go.id/ssgi-2024) |
| A2 | `cara-menimbang-dan-mengukur-anak` | Cara menimbang dan mengukur panjang atau tinggi anak dengan benar | pengukuran | Anak < 2 tahun diukur berbaring, ≥ 2 tahun berdiri; pakaian minimal; posisi kepala; mengapa ada koreksi 0,7 cm; sebaiknya diukur di posyandu | [WHO, Training course on child growth assessment](https://www.who.int/publications/i/item/9789241595070) |
| A3 | `memahami-hasil-status-gizi` | Memahami hasil: apa arti z-score dan kategori status gizi | pengukuran | Z-score dengan bahasa awam, 3 indeks dan artinya, tabel kategori Permenkes, hasil adalah skrining bukan diagnosis | Permenkes No. 2 Tahun 2020; [WHO Child Growth Standards](https://www.who.int/tools/child-growth-standards) |
| A4 | `asi-eksklusif-6-bulan` | ASI eksklusif 6 bulan pertama | asi-mpasi | Rekomendasi ASI eksklusif sampai 6 bulan dan dilanjutkan sampai 2 tahun atau lebih | [WHO, Infant and young child feeding](https://www.who.int/news-room/fact-sheets/detail/infant-and-young-child-feeding) |
| A5 | `mpasi-mulai-6-bulan` | MPASI mulai usia 6 bulan: kapan, apa, dan bagaimana | asi-mpasi | MPASI mulai 6 bulan, beragam, frekuensi dan tekstur bertahap sesuai umur, kebersihan | [WHO Guideline for complementary feeding 6–23 months](https://www.who.int/publications/i/item/9789240081864); [WHO, Infant and young child feeding](https://www.who.int/news-room/fact-sheets/detail/infant-and-young-child-feeding) |
| A6 | `protein-hewani-cegah-stunting` | Protein hewani untuk mencegah stunting | gizi-seimbang | Peran protein hewani (telur, ikan, ayam, daging, susu), contoh pangan lokal yang terjangkau | [Kemenkes, Protein hewani efektif cegah anak alami stunting](https://www.kemkes.go.id/id/protein-hewani-efektif-cegah-anak-alami-stunting); [Kemenkes, Penjelasan lengkap soal pangan cegah stunting](https://kemkes.go.id/id/penjelasan-lengkap-soal-pangan-cegah-stunting) |
| A7 | `berat-badan-anak-kurang` | Berat badan anak kurang: langkah yang bisa dilakukan | berat-badan | Arti BB kurang dan gizi kurang, pentingnya pemeriksaan, pola makan, pemantauan rutin, tanda bahaya | WHO IYCF (A4); Permenkes No. 2 Tahun 2020 |
| A8 | `anak-berisiko-gizi-lebih` | Anak berisiko gizi lebih: menjaga pola makan dan aktivitas | berat-badan | Arti berisiko gizi lebih dan obesitas, batasi minuman manis, aktivitas fisik, tidak membatasi makan tanpa saran tenaga kesehatan | [WHO, Infant and young child feeding](https://www.who.int/news-room/fact-sheets/detail/infant-and-young-child-feeding) |
| A9 | `kapan-ke-posyandu-dan-puskesmas` | Timbang rutin di posyandu dan kapan harus ke puskesmas | layanan-kesehatan | Timbang setiap bulan, bawa Buku KIA, tanda yang perlu segera diperiksa, peran kader dan bidan | Tim isi dari wawancara kader/bidan + sumber Kemenkes yang ditemukan tim |

Catatan untuk A3, A7, dan A9: tautan resmi Permenkes (peraturan.go.id) dan halaman Kemenkes tentang posyandu belum dicek isinya. Tim wajib mencari halaman resminya dan mencantumkan URL-nya.

## Pemetaan kategori ke artikel (`category_article`)

| Indeks | Kategori | Artikel (urutan) |
| --- | --- | --- |
| lhfa | `severely_stunted` | A1, A6, A9 |
| lhfa | `stunted` | A1, A6, A5 |
| lhfa | `normal_height` | A6 |
| lhfa | `tall` | A3, A9 |
| wfa | `severely_underweight` | A7, A9 |
| wfa | `underweight` | A7, A5 |
| wfa | `normal_weight` | A5 |
| wfa | `risk_overweight` | A8 |
| wflh | `severely_wasted` | A7, A9 |
| wflh | `wasted` | A7, A5 |
| wflh | `normal_nutrition` | A6 |
| wflh | `possible_risk_overweight` | A8 |
| wflh | `overweight` | A8 |
| wflh | `obese` | A8, A9 |

**Aturan pemilihan di halaman hasil (maksimal 3 artikel):**
1. Urutkan indeks dari tingkat terberat (`referral` > `attention` > `normal`). Jika tingkatnya sama, urutannya `lhfa` → `wflh` → `wfa` (stunting menjadi fokus utama, sehingga skenario demo menampilkan artikel stunting dan protein hewani).
2. Ambil artikel dari pemetaan sesuai urutan, lewati artikel yang sudah terpilih (tanpa duplikat), dan berhenti di 3.
3. Jika anak berumur < 6 bulan, sisipkan A4 di posisi pertama. Jika umurnya 6–23 bulan dan belum ada A5, tambahkan A5 sebagai pengganti artikel terakhir.
4. A2 (cara mengukur) selalu tampil sebagai link kecil di bawah hasil, tidak dihitung dalam 3 artikel.
