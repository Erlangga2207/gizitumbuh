<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Article;
use App\Models\CategoryArticle;
use App\Services\Anthropometry\AssessmentResult;
use Illuminate\Support\Collection;

/** Memilih maksimal 3 artikel personal sesuai aturan docs/CONTENT.md. */
class ArticleRecommender
{
    public const BREASTFEEDING_SLUG = 'asi-eksklusif-6-bulan';

    public const COMPLEMENTARY_FEEDING_SLUG = 'mpasi-mulai-6-bulan';

    public const MEASURING_SLUG = 'cara-menimbang-dan-mengukur-anak';

    /** @return Collection<int, Article> */
    public function forResult(AssessmentResult $result, int $limit = 3): Collection
    {
        // 1. Kategori sudah urut dari tingkat terberat.
        $categories = array_map(fn ($c) => $c->value, $result->categories());

        $mappings = CategoryArticle::query()
            ->with('article')
            ->whereIn('category_code', $categories)
            ->whereHas('article', fn ($q) => $q->published())
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn (CategoryArticle $m) => $m->category_code->value);

        // 2. Ambil sesuai urutan, tanpa duplikat, berhenti di batas.
        $picked = collect();
        foreach ($categories as $code) {
            foreach ($mappings->get($code, []) as $mapping) {
                if ($picked->count() >= $limit) {
                    break 2;
                }
                $picked->put($mapping->article_id, $mapping->article);
            }
        }

        // 3. Aturan umur: < 6 bln sisipkan ASI di depan; 6–23 bln pastikan ada MPASI.
        if ($result->ageInMonths < 6) {
            if ($article = $this->published(self::BREASTFEEDING_SLUG)) {
                $picked = collect([$article->id => $article])->union($picked)->take($limit);
            }
        } elseif ($result->ageInMonths <= 23) {
            $article = $this->published(self::COMPLEMENTARY_FEEDING_SLUG);
            if ($article && ! $picked->has($article->id)) {
                if ($picked->count() >= $limit) {
                    $picked->pop();
                }
                $picked->put($article->id, $article);
            }
        }

        return $picked->values();
    }

    private function published(string $slug): ?Article
    {
        return Article::published()->where('slug', $slug)->first();
    }
}
