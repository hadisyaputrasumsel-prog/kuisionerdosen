<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Prodi;
use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index(?string $frequencySlug = null)
    {
        $frequencyMap = [
            'per-semester' => 'Per Semester',
            'per-tahun' => 'Per Tahun',
            'per-kegiatan' => 'Per Kegiatan',
        ];

        $activeFrequency = null;
        if ($frequencySlug !== null) {
            if (!isset($frequencyMap[$frequencySlug])) {
                abort(404);
            }
            $activeFrequency = $frequencyMap[$frequencySlug];
        }

        $surveysQuery = Survey::where('is_active', true)
            ->orderBy('order_num')
            ->withCount(['activeQuestions', 'responses']);

        if ($activeFrequency !== null) {
            $surveysQuery->where('frequency', $activeFrequency);
        }

        $surveys = $surveysQuery->get();

        $groupedSurveys = [
            'Per Semester' => $surveys->where('frequency', 'Per Semester')->values(),
            'Per Tahun' => $surveys->where('frequency', 'Per Tahun')->values(),
            'Per Kegiatan' => $surveys->where('frequency', 'Per Kegiatan')->values(),
        ];

        $activePeriodes = Periode::where('is_active', true)->pluck('name')->toArray();
        $periodeLabel = count($activePeriodes) > 0 ? implode(', ', $activePeriodes) : 'Tahun Akademik Aktif';

        return view('surveys.index', compact(
            'surveys',
            'groupedSurveys',
            'activeFrequency',
            'frequencySlug',
            'periodeLabel'
        ));
    }

    public function show(string $slug)
    {
        $survey = Survey::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $questions = $survey->activeQuestions()->get();
        $groupedQuestions = $questions->groupBy('section');
        $prodis = Prodi::orderBy('name')->get();

        $activePeriodes = Periode::where('is_active', true)->pluck('name')->toArray();
        $defaultPeriode = count($activePeriodes) > 0
            ? trim(str_ireplace('REGULER', '', $activePeriodes[0]))
            : date('Y');

        $periodes = Periode::orderByDesc('id')->pluck('name')->map(function ($name) {
            return trim(str_ireplace('REGULER', '', $name));
        })->unique()->values();

        return view('surveys.show', compact('survey', 'groupedQuestions', 'prodis', 'defaultPeriode', 'periodes'));
    }

    public function submit(Request $request, string $slug)
    {
        $survey = Survey::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $activeQuestions = $survey->activeQuestions()->get();

        $rules = [
            'periode' => 'required|string|max:100',
            'prodi_id' => $survey->needs_prodi ? 'required|exists:prodis,id' : 'nullable|exists:prodis,id',
            'respondent_name' => 'nullable|string|max:150',
            'respondent_role' => 'nullable|string|max:100',
            'saran' => 'nullable|string',
        ];

        foreach ($activeQuestions as $q) {
            $rules['sq_' . $q->id] = 'required|integer|min:1|max:5';
        }

        $validated = $request->validate($rules);

        $answers = [];
        foreach ($activeQuestions as $q) {
            $answers['sq_' . $q->id] = (int) $validated['sq_' . $q->id];
        }

        SurveyResponse::create([
            'survey_id' => $survey->id,
            'periode' => $validated['periode'],
            'prodi_id' => $validated['prodi_id'] ?? null,
            'respondent_name' => $validated['respondent_name'] ?? null,
            'respondent_role' => $validated['respondent_role'] ?? $survey->target_respondent,
            'answers' => $answers,
            'saran' => $validated['saran'] ?? null,
        ]);

        return redirect()->route('form.success')->with('success', 'Kuisioner berhasil disubmit. Terima kasih!');
    }
}
