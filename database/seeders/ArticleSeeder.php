<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Enums\NutritionCategory;
use App\Models\Article;
use App\Models\CategoryArticle;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Artikel dari docs/CONTENT.md. Isi Markdown ada di database/data/articles/{slug}.md.
 * WAJIB diperiksa tim terhadap sumbernya sebelum lomba.
 */
class ArticleSeeder extends Seeder
{
    private const WHO_IYCF = ['WHO, Infant and young child feeding (fact sheet)', 'WHO', 'https://www.who.int/news-room/fact-sheets/detail/infant-and-young-child-feeding'];

    private const PERMENKES = ['Permenkes No. 2 Tahun 2020 tentang Standar Antropometri Anak (Berita Negara 2020 No. 7)', 'Kemenkes RI / peraturan.go.id', 'https://www.peraturan.go.id/files/bn7-2020.pdf'];

    public function run(): void
    {
        $articles = [
            'A1' => ['apa-itu-stunting', 'Apa itu stunting dan mengapa 1000 hari pertama penting', 'stunting',
                'Stunting adalah tanda kekurangan gizi dalam waktu lama. Kenali definisinya, dampaknya, dan mengapa 1000 hari pertama kehidupan sangat menentukan.', [
                    ['WHO, Stunting in a nutshell', 'WHO', 'https://www.who.int/news/item/19-11-2015-stunting-in-a-nutshell'],
                    ['Survei Status Gizi Indonesia (SSGI) 2024', 'Kemenkes BKPK', 'https://www.badankebijakan.kemkes.go.id/ssgi-2024'],
                ]],
            'A2' => ['cara-menimbang-dan-mengukur-anak', 'Cara menimbang dan mengukur panjang atau tinggi anak dengan benar', 'pengukuran',
                'Selisih satu sentimeter bisa mengubah hasil. Pelajari cara menimbang, kapan anak diukur berbaring atau berdiri, dan mengapa ada koreksi 0,7 cm.', [
                    ['WHO, Training course on child growth assessment', 'WHO', 'https://www.who.int/publications/i/item/9789241595070'],
                ]],
            'A3' => ['memahami-hasil-status-gizi', 'Memahami hasil: apa arti z-score dan kategori status gizi', 'pengukuran',
                'Penjelasan sederhana tentang z-score, tiga indeks status gizi, dan kategori menurut Permenkes No. 2 Tahun 2020.', [
                    self::PERMENKES,
                    ['WHO Child Growth Standards', 'WHO', 'https://www.who.int/tools/child-growth-standards'],
                ]],
            'A4' => ['asi-eksklusif-6-bulan', 'ASI eksklusif 6 bulan pertama', 'asi-mpasi',
                'WHO merekomendasikan ASI eksklusif selama 6 bulan pertama dan dilanjutkan sampai 2 tahun atau lebih. Ini alasannya dan tips agar menyusui lancar.', [
                    self::WHO_IYCF,
                ]],
            'A5' => ['mpasi-mulai-6-bulan', 'MPASI mulai usia 6 bulan: kapan, apa, dan bagaimana', 'asi-mpasi',
                'Mulai 6 bulan, bayi butuh makanan pendamping ASI. Panduan memilih makanan yang beragam, tekstur bertahap, dan menjaga kebersihan.', [
                    ['WHO Guideline for complementary feeding of infants and young children 6–23 months of age', 'WHO', 'https://www.who.int/publications/i/item/9789240081864'],
                    self::WHO_IYCF,
                ]],
            'A6' => ['protein-hewani-cegah-stunting', 'Protein hewani untuk mencegah stunting', 'gizi-seimbang',
                'Telur, ikan, ayam, dan daging membantu mencegah stunting. Contoh pangan hewani terjangkau dan cara memasukkannya ke menu anak.', [
                    ['Protein hewani efektif cegah anak alami stunting', 'Kemenkes RI', 'https://www.kemkes.go.id/id/protein-hewani-efektif-cegah-anak-alami-stunting'],
                    ['Penjelasan lengkap soal pangan cegah stunting', 'Kemenkes RI', 'https://kemkes.go.id/id/penjelasan-lengkap-soal-pangan-cegah-stunting'],
                ]],
            'A7' => ['berat-badan-anak-kurang', 'Berat badan anak kurang: langkah yang bisa dilakukan', 'berat-badan',
                'Arti hasil berat badan kurang dan gizi kurang, pentingnya pemeriksaan, pola makan yang mendukung, dan tanda bahaya yang perlu diwaspadai.', [
                    self::WHO_IYCF,
                    self::PERMENKES,
                ]],
            'A8' => ['anak-berisiko-gizi-lebih', 'Anak berisiko gizi lebih: menjaga pola makan dan aktivitas', 'berat-badan',
                'Arti hasil berisiko gizi lebih dan obesitas, cara membatasi minuman manis, mengajak anak aktif, dan mengapa tidak boleh diet tanpa saran tenaga kesehatan.', [
                    self::WHO_IYCF,
                    self::PERMENKES,
                ]],
            'A9' => ['kapan-ke-posyandu-dan-puskesmas', 'Timbang rutin di posyandu dan kapan harus ke puskesmas', 'layanan-kesehatan',
                'Mengapa balita perlu ditimbang setiap bulan, pentingnya Buku KIA, peran kader dan bidan, serta tanda yang perlu segera diperiksa.', [
                    ['Buku Panduan Orientasi Kader Posyandu', 'Kemenkes RI', 'https://ayosehat.kemkes.go.id/pub/files/files90046Buku%20Panduan%20Orientasi%20Kader%20Posyandu.pdf'],
                ]],
        ];

        $authorId = User::where('role', 'admin')->value('id');
        $ids = [];

        foreach ($articles as $key => [$slug, $title, $topic, $excerpt, $sources]) {
            $article = Article::firstOrNew(['slug' => $slug]);
            $article->fill([
                'title' => $title,
                'topic' => $topic,
                'excerpt' => $excerpt,
                'body' => trim(file_get_contents(database_path("data/articles/{$slug}.md"))),
                'status' => ArticleStatus::Published,
                'published_at' => $article->published_at ?? now(),
            ]);
            $article->author_id ??= $authorId;
            $article->save();

            $article->sources()->delete();
            $article->sources()->createMany(array_map(
                fn ($s) => ['title' => $s[0], 'publisher' => $s[1], 'url' => $s[2]],
                $sources,
            ));
            $ids[$key] = $article->id;
        }

        // Pemetaan kategori -> artikel (urutan = prioritas), docs/CONTENT.md.
        $mapping = [
            'severely_stunted' => ['A1', 'A6', 'A9'],
            'stunted' => ['A1', 'A6', 'A5'],
            'normal_height' => ['A6'],
            'tall' => ['A3', 'A9'],
            'severely_underweight' => ['A7', 'A9'],
            'underweight' => ['A7', 'A5'],
            'normal_weight' => ['A5'],
            'risk_overweight' => ['A8'],
            'severely_wasted' => ['A7', 'A9'],
            'wasted' => ['A7', 'A5'],
            'normal_nutrition' => ['A6'],
            'possible_risk_overweight' => ['A8'],
            'overweight' => ['A8'],
            'obese' => ['A8', 'A9'],
        ];

        CategoryArticle::query()->delete();
        foreach ($mapping as $code => $keys) {
            $category = NutritionCategory::from($code);
            foreach ($keys as $order => $key) {
                CategoryArticle::create([
                    'indicator' => $category->indicator(),
                    'category_code' => $category,
                    'article_id' => $ids[$key],
                    'sort_order' => $order,
                ]);
            }
        }
    }
}
