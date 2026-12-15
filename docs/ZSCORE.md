# Spesifikasi Perhitungan Status Gizi (z-score)

> Dokumen ini adalah **sumber kebenaran** untuk logika inti GiziTumbuh. Setiap perubahan logika harus mengubah dokumen ini lebih dulu, lalu test, baru kode.

## 1. Ruang lingkup

| Indeks | Kode | Tabel acuan | Rentang |
| --- | --- | --- | --- |
| Berat badan menurut umur (BB/U) | `wfa` | WHO weight-for-age | 0–60 bulan |
| Panjang/tinggi badan menurut umur (PB/U atau TB/U) | `lhfa` | WHO length/height-for-age | 0–60 bulan |
| Berat badan menurut panjang badan (BB/PB) | `wfl` | WHO weight-for-length | umur < 24 bulan, PB 45,0–110,0 cm |
| Berat badan menurut tinggi badan (BB/TB) | `wfh` | WHO weight-for-height | umur 24–60 bulan, TB 65,0–120,0 cm |

`wfl` dan `wfh` ditampilkan ke pengguna sebagai satu indeks: **BB/PB atau BB/TB** (`wflh`).

IMT/U dan lingkar kepala **tidak** termasuk MVP.

## 2. Sumber data

- Standar resmi Indonesia: **Permenkes No. 2 Tahun 2020 tentang Standar Antropometri Anak**. Permenkes ini memakai WHO Child Growth Standards untuk anak 0–60 bulan.
- Nilai L, M, S: **WHO Child Growth Standards** (tabel bulanan untuk BB/U dan PB-TB/U; tabel per 0,5 cm untuk BB/PB dan BB/TB).
- File seeder: `database/data/who_growth_references.csv` (730 baris). Asal file dan cara verifikasinya dijelaskan di `database/data/README.md`.

## 3. Input dan validasi

| Field | Tipe | Aturan |
| --- | --- | --- |
| `sex` | enum `male` / `female` | wajib |
| `birth_date` | date | wajib, tidak boleh di masa depan |
| `measured_at` | date | wajib, ≥ `birth_date`, ≤ hari ini |
| `weight_kg` | decimal(5,2) | wajib, 0,50–40,00 |
| `length_height_cm` | decimal(5,1) | wajib, 40,0–130,0 |
| `measurement_position` | enum `lying` (berbaring) / `standing` (berdiri) | wajib. Bawaan: `lying` jika umur < 24 bulan, `standing` jika ≥ 24 bulan |

## 4. Algoritma

### 4.1 Umur

```
age_in_days   = selisih hari measured_at - birth_date
age_in_months = jumlah bulan penuh kalender antara birth_date dan measured_at  (dibulatkan ke bawah)
```

- Tolak jika `age_in_months > 60`: "Kalkulator ini hanya untuk anak usia 0–60 bulan."
- **Jebakan Carbon 3:** di Laravel 11+ `diffInMonths()` mengembalikan float. Wajib `(int) floor(...)` dan pastikan arah selisihnya positif.

### 4.2 Koreksi panjang/tinggi (aturan WHO)

```
if age_in_months < 24 and position == standing: lh = length_height_cm + 0.7   // ubah ke panjang badan
if age_in_months >= 24 and position == lying:   lh = length_height_cm - 0.7   // ubah ke tinggi badan
else: lh = length_height_cm
```

Nilai `lh` hasil koreksi dipakai untuk TB/U dan BB/PB-BB/TB. Nilai asli tetap disimpan.

### 4.3 Memilih baris acuan

| Indeks | Kunci pencarian |
| --- | --- |
| `wfa` | `indicator=wfa, sex, measure=any, x=age_in_months` |
| `lhfa` | `indicator=lhfa, sex, measure = (age_in_months < 24 ? length : height), x=age_in_months` |
| `wfl` (umur < 24 bln) | `indicator=wfl, sex, measure=length, x=lh` |
| `wfh` (umur ≥ 24 bln) | `indicator=wfh, sex, measure=height, x=lh` |

Catatan: bulan ke-24 punya dua baris `lhfa`, yaitu `length` dan `height`. Untuk umur ≥ 24 selalu pakai `height`.

**Interpolasi (hanya `wfl`/`wfh`):** tabel berjarak 0,5 cm. Jika `lh` jatuh di antara dua titik, interpolasi linear nilai L, M, S:

```
t = (lh - x_bawah) / (x_atas - x_bawah)
L = L_bawah + (L_atas - L_bawah) * t     (sama untuk M dan S)
```

Jika `lh` di luar rentang tabel: z-score `wflh` = `null`, tampilkan "Panjang/tinggi badan di luar rentang tabel BB/PB atau BB/TB". Indeks lain tetap dihitung.

### 4.4 Rumus z-score (metode LMS WHO)

```
z = ((y / M) ^ L - 1) / (L * S)
```

`y` = berat badan (untuk `wfa`, `wfl`, `wfh`) atau `lh` (untuk `lhfa`).

**Restricted z-score untuk indeks berbasis berat** (`wfa`, `wfl`, `wfh`), sesuai metode WHO, hanya jika |z| > 3:

```
SD(k) = M * (1 + L * S * k) ^ (1 / L)

if z > 3:  z = 3 + (y - SD(3)) / (SD(3) - SD(2))
if z < -3: z = -3 + (y - SD(-3)) / (SD(-2) - SD(-3))
```

`lhfa` memakai L = 1 (sebaran normal), jadi tidak perlu koreksi ini.

**Pembulatan:** simpan dan klasifikasikan z-score yang sudah dibulatkan 2 desimal (`round($z, 2)`), supaya angka yang tampil selalu sama dengan kategorinya.

### 4.5 Validasi nilai tidak masuk akal (flag WHO)

Jika z-score di luar batas berikut, **jangan simpan**. Kembalikan error validasi "Nilai tampak tidak wajar, periksa kembali berat/panjang badan dan tanggal lahir."

| Indeks | Batas wajar |
| --- | --- |
| `wfa` | −6 ≤ z ≤ +5 |
| `lhfa` | −6 ≤ z ≤ +6 |
| `wflh` | −5 ≤ z ≤ +5 |

## 5. Klasifikasi (Permenkes No. 2 Tahun 2020)

Ambang batas disimpan di `config/anthropometry.php`, tidak di-hardcode di controller atau view.

**BB/U** (`wfa`)

| Kode | Label | Kondisi | Tingkat |
| --- | --- | --- | --- |
| `severely_underweight` | Berat badan sangat kurang | z < −3 | `referral` |
| `underweight` | Berat badan kurang | −3 ≤ z < −2 | `attention` |
| `normal_weight` | Berat badan normal | −2 ≤ z ≤ +1 | `normal` |
| `risk_overweight` | Risiko berat badan lebih | z > +1 | `attention` |

**PB/U atau TB/U** (`lhfa`)

| Kode | Label | Kondisi | Tingkat |
| --- | --- | --- | --- |
| `severely_stunted` | Sangat pendek | z < −3 | `referral` |
| `stunted` | Pendek | −3 ≤ z < −2 | `attention` |
| `normal_height` | Normal | −2 ≤ z ≤ +3 | `normal` |
| `tall` | Tinggi | z > +3 | `attention` |

**BB/PB atau BB/TB** (`wflh`)

| Kode | Label | Kondisi | Tingkat |
| --- | --- | --- | --- |
| `severely_wasted` | Gizi buruk | z < −3 | `referral` |
| `wasted` | Gizi kurang | −3 ≤ z < −2 | `attention` |
| `normal_nutrition` | Gizi baik (normal) | −2 ≤ z ≤ +1 | `normal` |
| `possible_risk_overweight` | Berisiko gizi lebih | +1 < z ≤ +2 | `attention` |
| `overweight` | Gizi lebih | +2 < z ≤ +3 | `attention` |
| `obese` | Obesitas | z > +3 | `referral` |

**Tingkat keseluruhan** (`overall_severity`) adalah tingkat terberat dari ketiga indeks dengan urutan `referral` > `attention` > `normal`.

| Tingkat | Label UI | Pesan wajib |
| --- | --- | --- |
| `normal` | Sesuai standar | "Pertahankan pola makan dan timbang rutin setiap bulan." |
| `attention` | Perlu perhatian | "Konsultasikan dengan kader posyandu atau bidan pada penimbangan berikutnya." |
| `referral` | Perlu dirujuk | "Segera bawa anak ke puskesmas atau tenaga kesehatan." |

Kategori `tall` diberi tingkat `attention` karena Permenkes menyebut anak yang sangat tinggi mungkin perlu diperiksa untuk gangguan endokrin. Tim boleh mengubahnya setelah berkonsultasi dengan tenaga kesehatan, asal dokumen ini ikut diperbarui.

## 6. Kasus uji wajib

Nilai yang diharapkan dihitung dengan implementasi referensi (Python) dari file CSV yang sama. Toleransi ±0,01. Semua kasus wajib ada di `tests/Unit/ZScoreCalculatorTest.php`.

| ID | Input | Indeks | z diharapkan | Kategori |
| --- | --- | --- | --- | --- |
| T1 | Laki-laki, 18 bln, BB 10,9385 kg | BB/U | 0,00 | Berat badan normal |
| T2 | Laki-laki, 18 bln, BB 8,5 kg | BB/U | −2,26 | Berat badan kurang |
| T3 | Laki-laki, 18 bln, PB 76,0 cm berbaring | PB/U | −2,32 | Pendek |
| T4 | Perempuan, 36 bln, TB 85,0 cm berdiri | TB/U | −2,64 | Pendek |
| T5 | Perempuan, ≥ 24 bln, TB 74,0 cm, BB 6,5 kg | BB/TB | −3,87 (restricted) | Gizi buruk |
| T6 | Laki-laki, 0 bln, BB 5,5 kg | BB/U | 3,77 (restricted) | Risiko berat badan lebih |
| T7 | Laki-laki, < 24 bln, PB 54,0 cm, BB 4,2693 kg | BB/PB | 0,00 | Gizi baik (normal) |
| T8 | Laki-laki, < 24 bln, PB 54,2 cm, BB 4,3 kg | BB/PB | −0,07 (interpolasi) | Gizi baik (normal) |
| T9 | Laki-laki, 24 bln, diukur **berbaring** 88,5 cm (dikoreksi jadi 87,8 cm) | TB/U | 0,22 | Normal |
| T10 | Perempuan, ≥ 24 bln, TB 100,0 cm, BB 19,5 kg | BB/TB | 2,60 | Gizi lebih |

Kasus tepi yang juga wajib diuji:

- Umur 61 bulan → ditolak.
- `measured_at` sebelum `birth_date` → ditolak.
- Laki-laki 0 bulan, PB 44,5 cm, BB 2,4 kg → `wflh` = `null` karena PB di bawah 45 cm (pesan di luar rentang), sedangkan BB/U dan PB/U tetap dihitung.
- Nilai batas: z = −2,00 → normal; z = −3,00 → kategori "kurang/pendek", bukan "sangat".
- Hasil di luar flag WHO (misalnya BB 40 kg pada umur 2 bulan) → ditolak, tidak tersimpan.

## 7. Implementasi referensi (Python, hanya untuk verifikasi)

```python
def z_raw(y, L, M, S):
    return ((y / M) ** L - 1) / (L * S)

def sd(L, M, S, k):
    return M * (1 + L * S * k) ** (1 / L)

def z_weight_based(y, L, M, S):
    z = z_raw(y, L, M, S)
    if z > 3:
        s3 = sd(L, M, S, 3)
        return 3 + (y - s3) / (s3 - sd(L, M, S, 2))
    if z < -3:
        s3 = sd(L, M, S, -3)
        return -3 + (y - s3) / (sd(L, M, S, -2) - s3)
    return z
```

## 8. Batasan yang wajib ditampilkan di UI

- Hasil adalah **skrining edukatif, bukan diagnosis**.
- Akurasi bergantung pada cara menimbang dan mengukur. Tautkan ke artikel cara mengukur.
- Halaman "Tentang & Metodologi" menjelaskan sumber tabel, rumus, dan kategori ini dalam bahasa awam.
