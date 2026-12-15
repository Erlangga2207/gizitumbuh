<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChildRequest;
use App\Models\Child;
use App\Services\Anthropometry\GrowthChartBuilder;
use App\Services\ArticleRecommender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function create(): View
    {
        return view('children.form', ['child' => new Child]);
    }

    public function store(ChildRequest $request): RedirectResponse
    {
        $child = $request->user()->children()->create($request->validated());

        return redirect()->route('children.show', $child)->with('status', "Data {$child->name} tersimpan. Tambahkan pengukuran pertama.");
    }

    public function show(Child $child, GrowthChartBuilder $charts, ArticleRecommender $recommender): View
    {
        Gate::authorize('view', $child);

        $measurements = $child->measurements()->orderByDesc('measured_at')->get();
        $latest = $measurements->first()?->toResult($child);

        return view('children.show', [
            'child' => $child,
            'measurements' => $measurements,
            'result' => $latest,
            'chart' => $measurements->isEmpty() ? null : $charts->build($child, $measurements),
            'articles' => $latest ? $recommender->forResult($latest) : collect(),
        ]);
    }

    public function edit(Child $child): View
    {
        Gate::authorize('update', $child);

        return view('children.form', ['child' => $child]);
    }

    public function update(ChildRequest $request, Child $child): RedirectResponse
    {
        Gate::authorize('update', $child);

        $child->update($request->validated());

        return redirect()->route('children.show', $child)->with('status', 'Data anak diperbarui.');
    }

    public function destroy(Request $request, Child $child): RedirectResponse
    {
        Gate::authorize('delete', $child);

        $child->delete();

        return redirect()->route('dashboard')->with('status', 'Data anak dan seluruh riwayatnya sudah dihapus.');
    }
}
