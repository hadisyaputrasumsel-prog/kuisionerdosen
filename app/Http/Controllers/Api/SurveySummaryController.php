<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AdminSurveyController;
use App\Http\Controllers\Controller;
use App\Models\Prodi;
use App\Models\Survey;
use Illuminate\Http\Request;

class SurveySummaryController extends Controller
{
    /**
     * API ringkasan (JSON, read-only, Bearer token) untuk AMIRA.
     * Parameter: kode_instrumen (wajib), periode (opsional), amira_unit_id / prodi_id (opsional).
     */
    public function index(Request $request)
    {
        $configuredToken = (string) config('services.amira.api_token');
        $providedToken = (string) $request->bearerToken();

        if ($configuredToken === '' || !hash_equals($configuredToken, $providedToken)) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $validated = $request->validate([
            'kode_instrumen' => 'required|string|max:30',
            'periode' => 'nullable|string|max:100',
            'amira_unit_id' => 'nullable|string|max:64',
            'prodi_id' => 'nullable|integer|exists:prodis,id',
        ]);

        $survey = Survey::where('kode_instrumen', $validated['kode_instrumen'])->first();
        if (!$survey) {
            return response()->json(['message' => 'Instrumen tidak ditemukan.'], 404);
        }

        $unit = null;
        if (!empty($validated['amira_unit_id'])) {
            $unit = Prodi::where('amira_unit_id', $validated['amira_unit_id'])->first();
            if (!$unit) {
                return response()->json(['message' => 'Unit AMIRA tidak ditemukan.'], 404);
            }
        } elseif (!empty($validated['prodi_id'])) {
            $unit = Prodi::find($validated['prodi_id']);
        }

        $subRequest = Request::create('/admin/laporan-ami', 'GET', array_filter([
            'survey_id' => $survey->id,
            'periode' => $validated['periode'] ?? null,
            'prodi_id' => $unit?->id,
        ]));

        $report = app(AdminSurveyController::class)->buildReportData($subRequest);

        if (!empty($report['privacyRestricted'])) {
            return response()->json([
                'kode_instrumen' => $survey->kode_instrumen,
                'periode' => $validated['periode'] ?? 'Semua Periode',
                'amira_unit_id' => $unit?->amira_unit_id,
                'privacy_restricted' => true,
                'message' => 'Rincian tidak ditampilkan (jumlah responden < 5 atau akses dibatasi).',
            ]);
        }

        $butir = collect($report['questionStats'])->values()->map(function ($qs, $idx) {
            return [
                'kode_butir' => 'B' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'section' => $qs['section'],
                'rata_rata' => $qs['mean'],
                'persentase_puas' => $qs['pct'],
                'kategori' => $qs['category'],
                'n' => $qs['count'],
                'n_tb' => $qs['tb_count'],
            ];
        });

        return response()->json([
            'kode_instrumen' => $survey->kode_instrumen,
            'judul' => $survey->title,
            'versi' => $survey->version ?? 1,
            'periode' => $validated['periode'] ?? 'Semua Periode',
            'amira_unit_id' => $unit?->amira_unit_id,
            'unit_nama' => $unit?->name ?? 'Semua Unit',
            'jumlah_responden' => $report['responses']->count(),
            'target_populasi' => $survey->target_populasi,
            'tingkat_respons_persen' => $report['responseRate'],
            'skor_rata_rata_skala4' => $report['overallMean'],
            'persentase_puas' => $report['overallPct'],
            'kategori' => $report['overallCategory'],
            'konversi_skala5' => (bool) $report['hasLegacyScale5'],
            'butir' => $butir,
            'tracer' => $report['tracerStats'],
        ]);
    }
}
