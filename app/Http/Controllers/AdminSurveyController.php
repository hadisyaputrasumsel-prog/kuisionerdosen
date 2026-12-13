<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Prodi;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\TracerResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AdminSurveyController extends Controller
{
    public function index(Request $request)
    {
        $surveys = Survey::orderBy('order_num')
            ->withCount(['questions' => fn ($q) => $q->where('is_active', true), 'responses'])
            ->get();

        $selectedSurvey = null;
        if ($request->filled('survey_id')) {
            $selectedSurvey = Survey::with(['questions' => fn ($q) => $q->where('is_active', true)->orderBy('order_num')])->find($request->survey_id);
        } elseif ($surveys->isNotEmpty()) {
            $selectedSurvey = Survey::with(['questions' => fn ($q) => $q->where('is_active', true)->orderBy('order_num')])->find($surveys->first()->id);
        }

        return view('admin.surveys.index', compact('surveys', 'selectedSurvey'));
    }

    public function toggleSurvey(Survey $survey)
    {
        $survey->update(['is_active' => !$survey->is_active]);
        ActivityLog::record('survey.toggle', 'Survey', $survey->id, [
            'kode_instrumen' => $survey->kode_instrumen,
            'is_active' => $survey->is_active,
        ]);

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

        $hasResponses = $survey->responses()->exists();
        $question = $survey->questions()->create([
            'section' => $validated['section'] ?: 'UMUM',
            'question_text' => $validated['question_text'],
            'order_num' => $validated['order_num'],
            'is_active' => $request->has('is_active'),
        ]);

        if ($hasResponses) {
            $survey->increment('version');
        }

        ActivityLog::record('survey_question.create', 'SurveyQuestion', $question->id, [
            'survey_id' => $survey->id,
            'survey_version' => $survey->fresh()->version,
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

        $survey = $question->survey;
        $hasResponses = $survey->responses()->exists();
        $textChanged = trim($question->question_text) !== trim($validated['question_text']);

        if ($hasResponses && $textChanged) {
            // Jangan menimpa teks butir yang sudah memiliki jawaban; buat revisi baru
            $question->update(['is_active' => false]);
            $newQ = $survey->questions()->create([
                'section' => $validated['section'] ?: 'UMUM',
                'condition_key' => $question->condition_key,
                'condition_value' => $question->condition_value,
                'question_text' => $validated['question_text'],
                'order_num' => $validated['order_num'],
                'is_active' => $request->has('is_active'),
            ]);
            $survey->increment('version');

            ActivityLog::record('survey_question.revise', 'SurveyQuestion', $newQ->id, [
                'replaced_question_id' => $question->id,
                'survey_version' => $survey->fresh()->version,
            ]);
        } else {
            $question->update([
                'section' => $validated['section'] ?: 'UMUM',
                'question_text' => $validated['question_text'],
                'order_num' => $validated['order_num'],
                'is_active' => $request->has('is_active'),
            ]);

            ActivityLog::record('survey_question.update', 'SurveyQuestion', $question->id, [
                'survey_id' => $survey->id,
            ]);
        }

        return redirect()->route('admin.surveys.index', ['survey_id' => $question->survey_id])
            ->with('success', 'Pertanyaan kuesioner AMI berhasil diperbarui.');
    }

    public function destroyQuestion(SurveyQuestion $question)
    {
        $survey = $question->survey;
        $surveyId = $question->survey_id;

        if ($survey->responses()->exists()) {
            $question->update(['is_active' => false]);
            $survey->increment('version');
            ActivityLog::record('survey_question.archive', 'SurveyQuestion', $question->id, [
                'survey_version' => $survey->fresh()->version,
            ]);
        } else {
            $questionId = $question->id;
            $question->delete();
            ActivityLog::record('survey_question.delete', 'SurveyQuestion', $questionId, [
                'survey_id' => $surveyId,
            ]);
        }

        return redirect()->route('admin.surveys.index', ['survey_id' => $surveyId])
            ->with('success', 'Pertanyaan berhasil dihapus/diarsipkan.');
    }

    public function report(Request $request)
    {
        $data = $this->buildReportData($request);
        return view('admin.surveys.report', $data);
    }

    public function exportCsv(Request $request)
    {
        $data = $this->buildReportData($request);
        $survey = $data['selectedSurvey'];
        if (!$survey) {
            return redirect()->back()->with('error', 'Tidak ada instrumen yang dipilih.');
        }

        $kode = $survey->kode_instrumen ?: 'IS-USS-26';
        $periode = $request->filled('periode') ? Str::slug($request->periode, '-') : 'semua-periode';
        $unitObj = $request->filled('prodi_id') ? Prodi::find($request->prodi_id) : null;
        $unitSlug = $unitObj ? Str::slug($unitObj->name, '-') : 'semua-unit';
        $amiraUnitId = $unitObj?->amira_unit_id ?? 'ALL';

        $filename = "{$kode}_{$periode}_{$unitSlug}.csv";

        return response()->streamDownload(function () use ($data, $kode, $request, $amiraUnitId) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter UTF-8 dengan benar
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'kode_instrumen',
                'periode',
                'id_unit_amira',
                'kode_butir',
                'rata_rata',
                'persentase_puas',
                'n',
                'n_tb',
            ]);

            $periodeVal = $request->input('periode', 'Semua Periode');
            foreach ($data['questionStats'] as $idx => $qs) {
                fputcsv($handle, [
                    $kode,
                    $periodeVal,
                    $amiraUnitId,
                    'B' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    $qs['mean'],
                    $qs['pct'],
                    $qs['count'],
                    $qs['tb_count'],
                ]);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printReport(Request $request)
    {
        $data = $this->buildReportData($request);
        $survey = $data['selectedSurvey'];
        $kode = $survey?->kode_instrumen ?: 'IS-USS-26';
        $periode = $request->filled('periode') ? Str::slug($request->periode, '-') : 'semua-periode';
        $unitObj = $request->filled('prodi_id') ? Prodi::find($request->prodi_id) : null;
        $unitSlug = $unitObj ? Str::slug($unitObj->name, '-') : 'semua-unit';

        $data['pdfTitle'] = "{$kode}_{$periode}_{$unitSlug}";
        $data['selectedPeriode'] = $request->input('periode', 'Semua Periode');
        $data['selectedUnitName'] = $unitObj?->name ?? 'Semua Unit / Prodi';

        return view('admin.surveys.print_report', $data);
    }

    public function sendToAmira(Request $request)
    {
        $apiUrl = (string) config('services.amira.api_url');
        $apiToken = (string) config('services.amira.api_token');

        if ($apiUrl === '' || $apiToken === '') {
            return redirect()->back()->with('warning', 'AMIRA_API_URL dan AMIRA_API_TOKEN belum dikonfigurasi di .env server.');
        }

        $data = $this->buildReportData($request);
        $survey = $data['selectedSurvey'];
        if (!$survey) {
            return redirect()->back()->with('error', 'Instrumen tidak ditemukan.');
        }

        $unitObj = $request->filled('prodi_id') ? Prodi::find($request->prodi_id) : null;

        try {
            $res = Http::withToken($apiToken)
                ->acceptJson()
                ->post(rtrim($apiUrl, '/') . '/bank-dokumen/survey-report', [
                    'kode_instrumen' => $survey->kode_instrumen,
                    'judul' => $survey->title,
                    'versi' => $survey->version ?? 1,
                    'periode' => $request->input('periode', 'Semua Periode'),
                    'amira_unit_id' => $unitObj?->amira_unit_id,
                    'jumlah_responden' => $data['responses']->count(),
                    'skor_rata_rata_skala4' => $data['overallMean'],
                    'persentase_puas' => $data['overallPct'],
                    'kategori' => $data['overallCategory'],
                ]);

            ActivityLog::record('amira.send_report', 'Survey', $survey->id, [
                'status' => $res->status(),
                'amira_unit_id' => $unitObj?->amira_unit_id,
            ]);

            if ($res->successful()) {
                return redirect()->back()->with('success', 'Laporan ringkasan berhasil dikirim ke Bank Dokumen AMIRA.');
            }

            return redirect()->back()->with('error', 'Gagal mengirim ke AMIRA (HTTP ' . $res->status() . ').');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Koneksi ke AMIRA gagal: ' . $e->getMessage());
        }
    }

    public function buildReportData(Request $request): array
    {
        $user = Auth::user();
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
        $hasLegacyScale5 = false;
        $privacyRestricted = false;
        $tracerStats = null;
        $responseRate = null;

        // Proteksi data pribadi: IS-15 (PPKPT) hanya boleh dilihat super_admin / admin_lpma
        if ($selectedSurvey && $selectedSurvey->kode_instrumen === 'IS-USS-26-15' && $user && !$user->hasRole('super_admin', 'admin_lpma')) {
            $privacyRestricted = true;
            return compact(
                'surveys', 'prodis', 'selectedSurvey', 'periodes', 'responses',
                'questionStats', 'sectionStats', 'sarans', 'overallMean',
                'overallPct', 'overallCategory', 'hasLegacyScale5', 'privacyRestricted', 'tracerStats'
            );
        }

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

            // Operator unit hanya melihat unitnya sendiri
            $effectiveProdiId = $request->input('prodi_id');
            if ($user && $user->isOperatorUnit() && $user->prodi_id) {
                $effectiveProdiId = $user->prodi_id;
            }
            if (!empty($effectiveProdiId)) {
                $query->where('prodi_id', $effectiveProdiId);
            }

            $responses = $query->orderByDesc('created_at')->get();

            // Perlindungan privasi: laporan rinci tidak ditampilkan jika responden < 5 pada filter kelompok
            if ($responses->count() > 0 && $responses->count() < 5 && (!empty($effectiveProdiId) || $selectedSurvey->kode_instrumen === 'IS-USS-26-15')) {
                $privacyRestricted = true;
                return compact(
                    'surveys', 'prodis', 'selectedSurvey', 'periodes', 'responses',
                    'questionStats', 'sectionStats', 'sarans', 'overallMean',
                    'overallPct', 'overallCategory', 'hasLegacyScale5', 'privacyRestricted', 'tracerStats'
                );
            }

            $totalScoreSum = 0;
            $totalAnswerCount = 0;
            $totalSatisfiedCount = 0;
            $sectionBuckets = [];

            foreach ($selectedSurvey->questions as $q) {
                $key = 'sq_' . $q->id;
                $sum = 0;
                $cnt = 0;
                $tbCnt = 0;
                $satisfiedCnt = 0;

                foreach ($responses as $resp) {
                    $ans = $resp->answers ?? [];
                    if (!array_key_exists($key, $ans)) {
                        continue;
                    }
                    if ($ans[$key] === null || $ans[$key] === 'TB') {
                        $tbCnt++;
                        continue;
                    }
                    if (is_numeric($ans[$key])) {
                        $raw = (float) $ans[$key];
                        $respMax = (int) ($resp->skala_maks ?? 5);
                        if ($respMax === 5) {
                            $hasLegacyScale5 = true;
                            $val4 = 1 + (($raw - 1) * 3 / 4);
                            $isSatisfied = $raw >= 4;
                        } else {
                            $val4 = $raw;
                            $isSatisfied = $raw >= 3;
                        }
                        $sum += $val4;
                        $cnt++;
                        if ($isSatisfied) {
                            $satisfiedCnt++;
                        }
                    }
                }

                $mean = $cnt > 0 ? round($sum / $cnt, 2) : 0;
                $pct = $cnt > 0 ? round(($satisfiedCnt / $cnt) * 100, 1) : 0;

                $questionStats[] = [
                    'id' => $q->id,
                    'section' => $q->section ?: 'UMUM',
                    'question_text' => $q->question_text,
                    'count' => $cnt,
                    'tb_count' => $tbCnt,
                    'mean' => $mean,
                    'pct' => $pct,
                    'category' => $cnt > 0 ? $this->getCategory($mean) : '-',
                ];

                $sec = $q->section ?: 'UMUM';
                if (!isset($sectionBuckets[$sec])) {
                    $sectionBuckets[$sec] = ['sum' => 0, 'cnt' => 0, 'sat' => 0];
                }
                $sectionBuckets[$sec]['sum'] += $sum;
                $sectionBuckets[$sec]['cnt'] += $cnt;
                $sectionBuckets[$sec]['sat'] += $satisfiedCnt;

                $totalScoreSum += $sum;
                $totalAnswerCount += $cnt;
                $totalSatisfiedCount += $satisfiedCnt;
            }

            foreach ($sectionBuckets as $secName => $b) {
                $sMean = $b['cnt'] > 0 ? round($b['sum'] / $b['cnt'], 2) : 0;
                $sectionStats[] = [
                    'section' => $secName,
                    'mean' => $sMean,
                    'pct' => $b['cnt'] > 0 ? round(($b['sat'] / $b['cnt']) * 100, 1) : 0,
                    'category' => $b['cnt'] > 0 ? $this->getCategory($sMean) : '-',
                ];
            }

            if ($totalAnswerCount > 0) {
                $overallMean = round($totalScoreSum / $totalAnswerCount, 2);
                $overallPct = round(($totalSatisfiedCount / $totalAnswerCount) * 100, 1);
                $overallCategory = $this->getCategory($overallMean);
            }

            $sarans = $responses->filter(fn($r) => !empty(trim((string) $r->saran)))->values();

            if (!empty($selectedSurvey->target_populasi) && $selectedSurvey->target_populasi > 0) {
                $responseRate = round(($responses->count() / $selectedSurvey->target_populasi) * 100, 1);
            }
        }

        if ($selectedSurvey && $selectedSurvey->slug === 'tracer-study-alumni') {
            $tracerQuery = TracerResponse::query();
            if ($request->filled('periode')) {
                $tracerQuery->where('periode', $request->periode);
            }
            if ($request->filled('prodi_id')) {
                $tracerQuery->where('prodi_id', $request->prodi_id);
            }
            $tracers = $tracerQuery->get();
            $totalTracer = $tracers->count();

            $waitTimes = $tracers->whereNotNull('waktu_tunggu_bulan')->pluck('waktu_tunggu_bulan');
            $avgWait = $waitTimes->count() > 0 ? round($waitTimes->avg(), 2) : 0;

            $working = $tracers->where('status_kerja', 'bekerja');
            $workingWithField = $working->whereNotNull('keeratan_bidang');
            $sesuaiCount = $workingWithField->whereIn('keeratan_bidang', ['sangat_erat', 'erat', 'cukup_erat'])->count();
            $pctSesuai = $workingWithField->count() > 0 ? round(($sesuaiCount / $workingWithField->count()) * 100, 1) : 0;

            $wirausahaCount = $tracers->where('status_kerja', 'wirausaha')->count();
            $pctWirausaha = $totalTracer > 0 ? round(($wirausahaCount / $totalTracer) * 100, 1) : 0;

            $tracerStats = [
                'total' => $totalTracer,
                'avg_waktu_tunggu' => $avgWait,
                'pct_kesesuaian_bidang' => $pctSesuai,
                'pct_wirausaha' => $pctWirausaha,
                'tingkat' => [
                    'lokal' => $working->where('tingkat_tempat_kerja', 'lokal')->count(),
                    'nasional' => $working->where('tingkat_tempat_kerja', 'nasional')->count(),
                    'multinasional' => $working->where('tingkat_tempat_kerja', 'multinasional')->count(),
                ],
                'status_counts' => [
                    'bekerja' => $working->count(),
                    'wirausaha' => $wirausahaCount,
                    'studi_lanjut' => $tracers->where('status_kerja', 'studi_lanjut')->count(),
                    'mencari_kerja' => $tracers->where('status_kerja', 'mencari_kerja')->count(),
                    'belum_memungkinkan' => $tracers->where('status_kerja', 'belum_memungkinkan')->count(),
                ],
            ];
        }

        return compact(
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
            'overallCategory',
            'hasLegacyScale5',
            'privacyRestricted',
            'tracerStats',
            'responseRate'
        );
    }

    public function getCategory(float $mean): string
    {
        if ($mean >= 3.26) return 'Sangat Baik';
        if ($mean >= 2.51) return 'Baik';
        if ($mean >= 1.76) return 'Cukup';
        return 'Kurang';
    }
}
