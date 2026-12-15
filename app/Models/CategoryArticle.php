<?php

namespace App\Models;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Pemetaan kategori status gizi ke artikel. Dikelola admin. */
#[Fillable(['indicator', 'category_code', 'article_id', 'sort_order'])]
class CategoryArticle extends Model
{
    protected $table = 'category_article';

    protected function casts(): array
    {
        return [
            'indicator' => DisplayIndicator::class,
            'category_code' => NutritionCategory::class,
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
