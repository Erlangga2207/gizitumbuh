<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use App\Enums\ArticleTopic;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['slug', 'title', 'topic', 'excerpt', 'body', 'status', 'published_at'])]
class Article extends Model
{
    protected function casts(): array
    {
        return [
            'topic' => ArticleTopic::class,
            'status' => ArticleStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            $article->reading_minutes = max(1, (int) ceil(str_word_count(strip_tags($article->body)) / 200));
        });
    }

    public function sources(): HasMany
    {
        return $this->hasMany(ArticleSource::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', ArticleStatus::Published)->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === ArticleStatus::Published && $this->published_at?->lte(now());
    }

    /** Markdown dirender aman: HTML mentah dibuang, link tidak aman dimatikan. */
    public function bodyHtml(): string
    {
        return Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }
}
