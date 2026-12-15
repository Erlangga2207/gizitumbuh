<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\MappingRequest;
use App\Models\Article;
use App\Models\CategoryArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MappingController extends Controller
{
    public function index(): View
    {
        return view('admin.mappings.index', [
            'indicators' => DisplayIndicator::cases(),
            'articles' => Article::orderBy('title')->get(['id', 'title', 'status']),
            'current' => CategoryArticle::orderBy('sort_order')->get()
                ->groupBy(fn (CategoryArticle $m) => $m->category_code->value)
                ->map(fn ($rows) => $rows->pluck('article_id')->all()),
        ]);
    }

    public function update(MappingRequest $request): RedirectResponse
    {
        $mappings = $request->validated('mappings', []);

        DB::transaction(function () use ($mappings) {
            CategoryArticle::query()->delete();
            foreach (NutritionCategory::cases() as $category) {
                foreach ($mappings[$category->value] ?? [] as $order => $articleId) {
                    CategoryArticle::create([
                        'indicator' => $category->indicator(),
                        'category_code' => $category,
                        'article_id' => $articleId,
                        'sort_order' => $order,
                    ]);
                }
            }
        });

        return redirect()->route('admin.mappings.index')->with('status', 'Pemetaan kategori ke artikel disimpan.');
    }
}
