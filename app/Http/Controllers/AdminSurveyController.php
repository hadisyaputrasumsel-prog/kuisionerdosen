<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;

class AdminSurveyController extends Controller
{
    public function index(Request $request)
    {
        $surveys = Survey::orderBy('order_num')
            ->withCount(['questions', 'responses'])
            ->get();

        $selectedSurvey = null;
        if ($request->filled('survey_id')) {
            $selectedSurvey = Survey::with('questions')->find($request->survey_id);
        } elseif ($surveys->isNotEmpty()) {
            $selectedSurvey = Survey::with('questions')->find($surveys->first()->id);
        }

        return view('admin.surveys.index', compact('surveys', 'selectedSurvey'));
    }

    public function toggleSurvey(Survey $survey)
    {
        $survey->update(['is_active' => !$survey->is_active]);
        return redirect()->back()->with('success', 'Status kuesioner berhasil diperbarui.');
    }

    public function storeQuestion(Request $request, Survey $survey)
    {
        $validated = $request->validate([
            'section' => 'nullable|string|max:255',
            'question_text' => 'required|string',
            'order_num' => 'required|integer|min:0',
            'is_active' => 'nullable',
        ]);

        $survey->questions()->create([
            'section' => $validated['section'] ?: 'UMUM',
            'question_text' => $validated['question_text'],
            'order_num' => $validated['order_num'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.surveys.index', ['survey_id' => $survey->id])
            ->with('success', 'Pertanyaan kuesioner AMI berhasil ditambahkan.');
    }

    public function updateQuestion(Request $request, SurveyQuestion $question)
    {
        $validated = $request->validate([
            'section' => 'nullable|string|max:255',
            'question_text' => 'required|string',
            'order_num' => 'required|integer|min:0',
            'is_active' => 'nullable',
        ]);

        $question->update([
            'section' => $validated['section'] ?: 'UMUM',
            'question_text' => $validated['question_text'],
            'order_num' => $validated['order_num'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.surveys.index', ['survey_id' => $question->survey_id])
            ->with('success', 'Pertanyaan kuesioner AMI berhasil diperbarui.');
    }

    public function destroyQuestion(SurveyQuestion $question)
    {
        $surveyId = $question->survey_id;
        $question->delete();

        return redirect()->route('admin.surveys.index', ['survey_id' => $surveyId])
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $surveys = Survey::orderBy('order_num')->get();
        $prodis = Prodi::orderBy('name')->get();

        $selectedSurvey = $request->filled('survey_id')
            ? Survey::with('questions')->find($request->survey_id)
            : ($surveys->first() ? Survey::with('questions')->find($surveys->first()->id) : null);

        $periodes = collect();
        $responses = collect();
        $questionStats = [];
        $sectionStats = [];
        $sarans = collect();
        $overallMean = 0;
        $overallPct = 0;
        $overallCategory = '-';

        if ($selectedSurvey) {
            $periodes = SurveyResponse::where('survey_id', $selectedSurvey->id)
                ->whereNotNull('periode')
                ->distinct()
                ->orderByDesc('periode')
                ->pluck('periode');

            $query = SurveyResponse::with('prodi')
                ->where('survey_id', $selectedSurvey->id);

            if ($request->filled('periode')) {
                $query->where('periode', $request->periode);
            }
            if ($request->filled('prodi_id')) {
                $query->where('prodi_id', $request->prodi_id);
            }

            $responses = $query->orderByDesc('created_at')->get();

            $totalScoreSum = 0;
            $totalAnswerCount = 0;
            $sectionBuckets = [];

            foreach ($selectedSurvey->questions as $q) {
                $key = 'sq_' . $q->id;
                $sum = 0;
                $cnt = 0;

                foreach ($responses as $resp) {
                    $ans = $resp->answers ?? [];
                    if (isset($ans[$key]) && is_numeric($ans[$key])) {
                        $val = (float) $ans[$key];
                        $sum += $val;
                        $cnt++;
                    }
                }

                $mean = $cnt > 0 ? round($sum / $cnt, 2) : 0;
                $pct = $cnt > 0 ? round(($mean / 5) * 100, 1) : 0;

                $questionStats[] = [
                    'id' => $q->id,
                    'section' => $q->section ?: 'UMUM',
                    'question_text' => $q->question_text,
                    'count' => $cnt,
                    'mean' => $mean,
                    'pct' => $pct,
                    'category' => $cnt > 0 ? $this->getCategory($mean) : '-',
                ];

                $sec = $q->section ?: 'UMUM';
                if (!isset($sectionBuckets[$sec])) {
                    $sectionBuckets[$sec] = ['sum' => 0, 'cnt' => 0];
                }
                $sectionBuckets[$sec]['sum'] += $sum;
                $sectionBuckets[$sec]['cnt'] += $cnt;

                $totalScoreSum += $sum;
                $totalAnswerCount += $cnt;
            }

            foreach ($sectionBuckets as $secName => $b) {
                $sMean = $b['cnt'] > 0 ? round($b['sum'] / $b['cnt'], 2) : 0;
                $sectionStats[] = [
                    'section' => $secName,
                    'mean' => $sMean,
                    'pct' => $b['cnt'] > 0 ? round(($sMean / 5) * 100, 1) : 0,
                    'category' => $b['cnt'] > 0 ? $this->getCategory($sMean) : '-',
                ];
            }

            if ($totalAnswerCount > 0) {
                $overallMean = round($totalScoreSum / $totalAnswerCount, 2);
                $overallPct = round(($overallMean / 5) * 100, 1);
                $overallCategory = $this->getCategory($overallMean);
            }

            $sarans = $responses->filter(fn($r) => !empty(trim((string) $r->saran)))->values();
        }

        return view('admin.surveys.report', compact(
            'surveys',
            'prodis',
            'selectedSurvey',
            'periodes',
            'responses',
            'questionStats',
            'sectionStats',
            'sarans',
            'overallMean',
            'overallPct',
            'overallCategory'
        ));
    }

    private function getCategory(float $mean): string
    {
        if ($mean >= 4.21) return 'Sangat Baik';
        if ($mean >= 3.41) return 'Baik';
        if ($mean >= 2.61) return 'Cukup';
        if ($mean >= 1.81) return 'Kurang Baik';
        return 'Sangat Kurang Baik';
    }
}
