<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::withCount('sources')->latest('updated_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article(['status' => ArticleStatus::Draft])]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = new Article;
        $article->author_id = $request->user()->id;
        $this->save($article, $request);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel dibuat.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', ['article' => $article->load('sources')]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $this->save($article, $request);

        return redirect()->route('admin.articles.index')->with('status', 'Artikel diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Artikel dihapus.');
    }

    private function save(Article $article, ArticleRequest $request): void
    {
        $data = $request->safe()->except('sources');

        DB::transaction(function () use ($article, $data, $request) {
            $article->fill($data);
            if ($article->status === ArticleStatus::Published && $article->published_at === null) {
                $article->published_at = now();
            }
            $article->save();

            $article->sources()->delete();
            $article->sources()->createMany($request->validated('sources', []));
        });
    }
}
