<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckRequest;
use App\Services\Anthropometry\AssessmentService;
use App\Services\ArticleRecommender;
use Illuminate\View\View;

/** Cek status gizi tamu. Hasil hanya ditampilkan, tidak disimpan. */
class CheckController extends Controller
{
    public function create(): View
    {
        return view('check.create');
    }

    public function store(CheckRequest $request, AssessmentService $assessment, ArticleRecommender $recommender): View
    {
        $result = $assessment->assess($request->toAssessmentInput());

        return view('check.result', [
            'result' => $result,
            'articles' => $recommender->forResult($result),
        ]);
    }
}
