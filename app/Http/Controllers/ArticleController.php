<?php

namespace App\Http\Controllers;

use App\Enums\ArticleTopic;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $topic = $request->validate(['topik' => ['nullable', Rule::enum(ArticleTopic::class)]])['topik'] ?? null;

        return view('articles.index', [
            'topic' => $topic ? ArticleTopic::from($topic) : null,
            'articles' => Article::published()
                ->when($topic, fn ($q) => $q->where('topic', $topic))
                ->latest('published_at')
                ->get(),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->isPublished() || request()->user()?->can('admin'), 404);

        $article->load('sources');

        return view('articles.show', [
            'article' => $article,
            'related' => Article::published()
                ->where('topic', $article->topic)
                ->whereKeyNot($article->id)
                ->take(2)
                ->get(),
        ]);
    }
}
