<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeasurementRequest;
use App\Models\Child;
use App\Models\Measurement;
use App\Services\Anthropometry\AssessmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class MeasurementController extends Controller
{
    public function store(StoreMeasurementRequest $request, Child $child, AssessmentService $assessment): RedirectResponse
    {
        $result = $assessment->assess($request->toAssessmentInput());

        if ($child->measurements()->whereDate('measured_at', $result->input->measuredAt)->exists()) {
            throw ValidationException::withMessages(['measured_at' => 'Sudah ada pengukuran pada tanggal ini. Hapus yang lama jika ingin menggantinya.']);
        }

        $child->measurements()->create($result->toMeasurementAttributes());

        return redirect()->route('children.show', $child)->with('status', 'Pengukuran tersimpan.');
    }

    /** Scoped binding memastikan pengukuran memang milik anak di URL. */
    public function destroy(Child $child, Measurement $measurement): RedirectResponse
    {
        Gate::authorize('update', $child);

        $measurement->delete();

        return redirect()->route('children.show', $child)->with('status', 'Pengukuran dihapus.');
    }
}
