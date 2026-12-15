# Rancangan Database

MySQL 8, charset `utf8mb4`. Penamaan tabel jamak `snake_case` (konvensi Laravel). Semua tabel punya `id` BIGINT UNSIGNED dan `created_at`/`updated_at`, kecuali disebut lain.

## ERD

```mermaid
erDiagram
    users ||--o{ children : "memiliki"
    children ||--o{ measurements : "punya riwayat"
    users ||--o{ articles : "menulis (admin)"
    articles ||--o{ article_sources : "merujuk"
    articles ||--o{ category_article : "dipetakan ke"
    growth_references

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "parent | admin"
    }
    children {
        bigint id PK
        bigint user_id FK
        string name
        enum sex "male | female"
        date birth_date
    }
    measurements {
        bigint id PK
        bigint child_id FK
        date measured_at
        int age_in_days
        tinyint age_in_months
        decimal weight_kg
        decimal length_height_cm
        enum measurement_position "lying | standing"
        decimal zscore_wfa
        decimal zscore_lhfa
        decimal zscore_wflh
        string category_wfa
        string category_lhfa
        string category_wflh
        enum overall_severity "normal | attention | referral"
    }
    growth_references {
        bigint id PK
        enum indicator "wfa | lhfa | wfl | wfh"
        enum sex
        enum measure "any | length | height"
        decimal x
        decimal l
        decimal m
        decimal s
    }
    articles {
        bigint id PK
        string slug UK
        string title
        string topic
        longtext body
        enum status "draft | published"
        timestamp published_at
        bigint author_id FK
    }
    article_sources {
        bigint id PK
        bigint article_id FK
        string title
        string publisher
        string url
    }
    category_article {
        bigint id PK
        enum indicator "wfa | lhfa | wflh"
        string category_code
        bigint article_id FK
        tinyint sort_order
    }
```

## Tabel

### `users`
Tabel bawaan Laravel ditambah:

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `role` | ENUM('parent','admin') | NOT NULL, default `parent` |

`role` **tidak boleh** masuk `$fillable` dan tidak boleh diisi dari form pendaftaran (mencegah mass assignment). Akun admin dibuat lewat seeder.

### `children`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `user_id` | FK → users.id | ON DELETE CASCADE, index |
| `name` | VARCHAR(60) | nama panggilan, NOT NULL |
| `sex` | ENUM('male','female') | NOT NULL |
| `birth_date` | DATE | NOT NULL |

### `measurements`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `child_id` | FK → children.id | ON DELETE CASCADE |
| `measured_at` | DATE | NOT NULL |
| `age_in_days` | SMALLINT UNSIGNED | dihitung server |
| `age_in_months` | TINYINT UNSIGNED | dihitung server, 0–60 |
| `weight_kg` | DECIMAL(5,2) | input asli |
| `length_height_cm` | DECIMAL(5,1) | input asli (sebelum koreksi 0,7) |
| `measurement_position` | ENUM('lying','standing') | NOT NULL |
| `zscore_wfa`, `zscore_lhfa`, `zscore_wflh` | DECIMAL(5,2) NULL | `null` jika di luar rentang tabel |
| `category_wfa`, `category_lhfa`, `category_wflh` | VARCHAR(40) NULL | kode kategori dari `docs/ZSCORE.md` |
| `overall_severity` | ENUM('normal','attention','referral') | NOT NULL |

Constraint dan index:
- `UNIQUE (child_id, measured_at)`: satu pengukuran per hari per anak.
- Index `(child_id, measured_at)` untuk riwayat dan grafik (otomatis tercakup oleh UNIQUE di atas).

**Kenapa z-score disimpan, bukan dihitung ulang setiap kali?** Riwayat menjadi snapshot hasil pada saat pengukuran, halaman riwayat dan grafik lebih cepat, dan tabel acuan tidak berubah. Jika tabel acuan diganti, sediakan perintah `php artisan measurements:recalculate`. Ini termasuk nice-to-have.

### `growth_references`
Diisi dari `database/data/who_growth_references.csv` lewat `GrowthReferenceSeeder`. Data hanya-baca, tanpa timestamps.

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `indicator` | ENUM('wfa','lhfa','wfl','wfh') | NOT NULL |
| `sex` | ENUM('male','female') | NOT NULL |
| `measure` | ENUM('any','length','height') | NOT NULL |
| `x` | DECIMAL(5,1) | umur (bulan) atau cm |
| `l` | DECIMAL(9,5) | |
| `m` | DECIMAL(9,4) | |
| `s` | DECIMAL(9,5) | |
| `sd3neg`, `sd2neg`, `sd1neg`, `sd0`, `sd1`, `sd2`, `sd3` | DECIMAL(6,1) | untuk menggambar grafik |

- `UNIQUE (indicator, sex, measure, x)`. Index ini juga dipakai untuk lookup.
- Setelah seeding, jumlah baris harus tepat 730 (dicek oleh test).

### `articles`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `slug` | VARCHAR(160) | UNIQUE |
| `title` | VARCHAR(160) | NOT NULL |
| `topic` | VARCHAR(40) | salah satu dari `stunting`, `pengukuran`, `asi-mpasi`, `gizi-seimbang`, `berat-badan`, `layanan-kesehatan` (divalidasi lewat enum PHP) |
| `excerpt` | VARCHAR(300) | ringkasan untuk kartu |
| `body` | LONGTEXT | Markdown |
| `reading_minutes` | TINYINT UNSIGNED | dihitung saat simpan |
| `status` | ENUM('draft','published') | default `draft` |
| `published_at` | TIMESTAMP NULL | |
| `author_id` | FK → users.id NULL | ON DELETE SET NULL |

Index: `(status, published_at)`.

### `article_sources`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `article_id` | FK → articles.id | ON DELETE CASCADE |
| `title` | VARCHAR(200) | NOT NULL |
| `publisher` | VARCHAR(120) | misalnya "WHO" atau "Kemenkes RI" |
| `url` | VARCHAR(500) | divalidasi sebagai URL `https` |

### `category_article`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `indicator` | ENUM('wfa','lhfa','wflh') | NOT NULL |
| `category_code` | VARCHAR(40) | divalidasi terhadap enum kategori PHP |
| `article_id` | FK → articles.id | ON DELETE CASCADE |
| `sort_order` | TINYINT UNSIGNED | default 0 |

- `UNIQUE (indicator, category_code, article_id)`.
- Kategori **tidak** dibuat sebagai tabel karena nilainya tetap dari Permenkes dan dikelola sebagai PHP enum (`App\Enums\NutritionCategory`). Pemetaan ke artikel dibuat sebagai data agar admin bisa mengubahnya tanpa deploy ulang.

## Seeder

| Seeder | Isi |
| --- | --- |
| `GrowthReferenceSeeder` | 730 baris dari CSV, dimasukkan dengan `insert` per batch 200 baris |
| `AdminUserSeeder` | 1 admin, kredensial dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`), **tidak** di-hardcode |
| `ArticleSeeder` | 8–10 artikel dari `docs/CONTENT.md` beserta sumber dan pemetaannya |
| `DemoSeeder` | Hanya untuk demo, tidak dijalankan otomatis di production: 1 akun orang tua demo dan 2 anak dengan riwayat 6 bulan (satu tren normal, satu tren menurun ke arah pendek) |

## Query penting

- Riwayat anak: `$child->measurements()->orderByDesc('measured_at')->get()`
- Dasbor: anak milik user beserta pengukuran terakhirnya. Gunakan `latestOfMany` agar tidak terjadi N+1:
  `public function latestMeasurement(): HasOne { return $this->hasOne(Measurement::class)->latestOfMany('measured_at'); }`
- Lookup LMS: lewat `GrowthReferenceRepository`, yang memuat semua baris satu indikator dan jenis kelamin sekali lalu menyimpannya di cache (`Cache::rememberForever`). Interpolasi dilakukan di PHP.
