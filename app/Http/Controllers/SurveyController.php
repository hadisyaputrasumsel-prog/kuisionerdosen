<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Prodi;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\TracerResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        if (!$survey->isCurrentlyOpen()) {
            abort(403, 'Jendela pengisian untuk kuesioner ini sedang ditutup.');
        }

        $questions = $survey->activeQuestions()->get();
        $groupedQuestions = $questions->groupBy('section');

        // Hanya instrumen unit/SDM yang menampilkan seluruh unit layanan; instrumen mahasiswa/prodi hanya menampilkan Program Studi
        $unitWideInstruments = ['IS-USS-26-06', 'IS-USS-26-10', 'IS-USS-26-12', 'IS-USS-26-15'];
        $prodis = in_array($survey->kode_instrumen, $unitWideInstruments, true)
            ? Prodi::orderBy('unit_type')->orderBy('name')->get()
            : Prodi::where('unit_type', 'prodi')->orderBy('name')->get();

        $activePeriodes = Periode::activeNamesFor($survey->frequency);
        $defaultPeriode = count($activePeriodes) > 0
            ? trim(str_ireplace('REGULER', '', $activePeriodes[0]))
            : date('Y') . '/' . (date('Y') + 1);

        $periodes = Periode::where('frequency', $survey->frequency)
            ->orderByDesc('id')
            ->pluck('name')
            ->map(fn ($name) => trim(str_ireplace('REGULER', '', $name)))
            ->filter()
            ->unique()
            ->values();

        if ($periodes->isEmpty()) {
            $periodes = Periode::orderByDesc('id')
                ->pluck('name')
                ->map(fn ($name) => trim(str_ireplace('REGULER', '', $name)))
                ->filter()
                ->unique()
                ->values();
        }
        if (!$periodes->contains($defaultPeriode)) {
            $periodes->prepend($defaultPeriode);
        }

        $captchaQuestion = null;
        if (in_array($survey->kode_instrumen, ['IS-USS-26-03', 'IS-USS-26-05', 'IS-USS-26-14'], true)) {
            $a = random_int(1, 9);
            $b = random_int(1, 9);
            session(['survey_captcha_answer_' . $survey->id => $a + $b]);
            $captchaQuestion = "Berapa hasil {$a} + {$b}?";
        }

        return view('surveys.show', compact('survey', 'groupedQuestions', 'prodis', 'defaultPeriode', 'periodes', 'captchaQuestion'));
    }

    public function submit(Request $request, string $slug)
    {
        $survey = Survey::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if (!$survey->isCurrentlyOpen()) {
            abort(403, 'Jendela pengisian untuk kuesioner ini sedang ditutup.');
        }

        $activeQuestions = $survey->activeQuestions()->get();

        $rules = [
            'periode' => 'required|string|max:100',
            'prodi_id' => $survey->needs_prodi ? 'required|exists:prodis,id' : 'nullable|exists:prodis,id',
            'respondent_name' => 'nullable|string|max:150',
            'respondent_role' => 'nullable|string|max:100',
            'saran' => 'nullable|string',
        ];

        $skalaMaks = $survey->skala_maks ?: 4;
        $allowedValues = implode(',', array_merge(range(1, $skalaMaks), ['TB']));

        foreach ($activeQuestions as $q) {
            if (!empty($q->condition_key)) {
                $allowedRoles = explode('|', (string) $q->condition_value);
                if (!in_array((string) $request->input($q->condition_key), $allowedRoles, true)) {
                    $rules['sq_' . $q->id] = 'nullable|in:' . $allowedValues;
                    continue;
                }
            }
            $rules['sq_' . $q->id] = 'required|in:' . $allowedValues;
        }

        if ($survey->kode_instrumen === 'IS-USS-26-03') {
            $rules['skala_instansi'] = 'required|in:lokal,nasional,multinasional';
            $rules['kesediaan_rekrut'] = 'required|in:ya,tidak';
        }

        $needsNimDedup = $survey->kode_instrumen === 'IS-USS-26-07';
        if ($needsNimDedup) {
            $rules['nim_verifikasi'] = 'required|string|min:5|max:30|regex:/^[A-Za-z0-9.\-]+$/';
        }

        if ($survey->slug === 'peninjauan-kurikulum-needs-assessment') {
            $rules['cpl_tambahan'] = 'nullable|string';
            $rules['mk_diperbarui'] = 'nullable|string';
        }

        $needsCaptcha = in_array($survey->kode_instrumen, ['IS-USS-26-03', 'IS-USS-26-05', 'IS-USS-26-14'], true);
        if ($needsCaptcha) {
            $rules['captcha_answer'] = 'required|integer';
        }

        $isTracer = $survey->slug === 'tracer-study-alumni';
        if ($isTracer) {
            $rules = array_merge($rules, [
                'nim' => 'required|string|max:40',
                'nama' => 'required|string|max:150',
                'tahun_masuk' => 'required|integer|min:1990|max:2035',
                'tahun_lulus' => 'required|integer|min:1995|max:2035',
                'kontak' => 'required|string|max:150',
                'status_kerja' => 'required|in:bekerja,wirausaha,studi_lanjut,mencari_kerja,belum_memungkinkan',
                'bulan_mulai_cari_kerja' => 'nullable|integer|min:0|max:60',
                'jumlah_lamaran' => 'nullable|integer|min:0|max:999',
                'waktu_tunggu_bulan' => 'nullable|numeric|min:0|max:60',
                'nama_tempat_kerja' => 'nullable|string|max:200',
                'jabatan' => 'nullable|string|max:150',
                'jenis_instansi' => 'nullable|string|max:80',
                'tingkat_tempat_kerja' => 'nullable|in:lokal,nasional,multinasional',
                'sertifikat_kompetensi' => 'nullable|string|max:200',
                'rentang_pendapatan' => 'nullable|string|max:80',
                'keeratan_bidang' => 'nullable|in:sangat_erat,erat,cukup_erat,kurang_erat,tidak_erat',
                'tingkat_pendidikan_sesuai' => 'nullable|in:setingkat_lebih_tinggi,sama,lebih_rendah,tidak_perlu_pt',
                'nama_usaha' => 'nullable|string|max:200',
                'bidang_usaha' => 'nullable|string|max:150',
                'tahun_mulai_usaha' => 'nullable|integer|min:1995|max:2035',
                'jumlah_karyawan' => 'nullable|integer|min:0',
                'nama_pt_lanjut' => 'nullable|string|max:200',
                'prodi_lanjut' => 'nullable|string|max:150',
                'jenjang_lanjut' => 'nullable|string|max:30',
                'sumber_biaya' => 'nullable|string|max:80',
                'kompetensi' => 'required|array',
                'kompetensi.*.dikuasai' => 'required|integer|min:1|max:5',
                'kompetensi.*.dibutuhkan' => 'required|integer|min:1|max:5',
            ]);
        }

        $validated = $request->validate($rules);

        if ($needsCaptcha) {
            $expectedCaptcha = session('survey_captcha_answer_' . $survey->id);
            if ($expectedCaptcha === null || (int) $validated['captcha_answer'] !== (int) $expectedCaptcha) {
                return redirect()->back()->withInput()->withErrors(['captcha_answer' => 'Jawaban verifikasi anti-spam tidak sesuai.']);
            }
            session()->forget('survey_captcha_answer_' . $survey->id);
        }

        $answers = [];
        foreach ($activeQuestions as $q) {
            if (!empty($q->condition_key)) {
                $allowedRoles = explode('|', (string) $q->condition_value);
                if (!in_array((string) $request->input($q->condition_key), $allowedRoles, true)) {
                    $answers['sq_' . $q->id] = null;
                    continue;
                }
            }
            $rawVal = $validated['sq_' . $q->id] ?? null;
            $answers['sq_' . $q->id] = ($rawVal === null || $rawVal === 'TB') ? null : (int) $rawVal;
        }

        if ($survey->kode_instrumen === 'IS-USS-26-03') {
            $answers['_meta'] = [
                'skala_instansi' => $validated['skala_instansi'],
                'kesediaan_rekrut' => $validated['kesediaan_rekrut'],
            ];
        }

        $saranText = $validated['saran'] ?? null;
        if ($survey->slug === 'peninjauan-kurikulum-needs-assessment') {
            $extra = [];
            if (!empty($validated['cpl_tambahan'])) {
                $extra[] = 'CPL perlu ditambah: ' . trim($validated['cpl_tambahan']);
            }
            if (!empty($validated['mk_diperbarui'])) {
                $extra[] = 'Mata kuliah perlu diperbarui: ' . trim($validated['mk_diperbarui']);
            }
            if (!empty($extra)) {
                $saranText = trim(implode("\n", $extra) . ($saranText ? "\nSaran: " . $saranText : ''));
            }
        }

        $nimHash = null;
        if ($needsNimDedup) {
            $nimNorm = strtoupper(trim((string) $validated['nim_verifikasi']));
            $nimHash = hash_hmac('sha256', $survey->kode_instrumen . ':' . $nimNorm, (string) config('app.key'));
            $exists = SurveyResponse::where('survey_id', $survey->id)
                ->where('periode', $validated['periode'])
                ->where('nim_hash', $nimHash)
                ->exists();
            if ($exists) {
                return redirect()->back()->withInput()->withErrors([
                    'nim_verifikasi' => 'NIM ini sudah pernah mengisi kuesioner ini pada periode tersebut.',
                ]);
            }
        }

        DB::transaction(function () use ($survey, $validated, $answers, $isTracer, $skalaMaks, $saranText, $nimHash) {
            $response = SurveyResponse::create([
                'survey_id' => $survey->id,
                'periode' => $validated['periode'],
                'prodi_id' => $validated['prodi_id'] ?? null,
                'respondent_name' => $isTracer ? $validated['nama'] : ($validated['respondent_name'] ?? null),
                'respondent_role' => $isTracer ? $validated['status_kerja'] : ($validated['respondent_role'] ?? $survey->target_respondent),
                'nim_hash' => $nimHash,
                'skala_maks' => $skalaMaks,
                'survey_version' => $survey->version ?? 1,
                'answers' => $answers,
                'saran' => $saranText,
            ]);

            if ($isTracer) {
                TracerResponse::create([
                    'survey_response_id' => $response->id,
                    'prodi_id' => $validated['prodi_id'] ?? null,
                    'periode' => $validated['periode'],
                    'nim' => $validated['nim'],
                    'nama' => $validated['nama'],
                    'tahun_masuk' => $validated['tahun_masuk'],
                    'tahun_lulus' => $validated['tahun_lulus'],
                    'kontak' => $validated['kontak'],
                    'status_kerja' => $validated['status_kerja'],
                    'bulan_mulai_cari_kerja' => $validated['bulan_mulai_cari_kerja'] ?? null,
                    'jumlah_lamaran' => $validated['jumlah_lamaran'] ?? null,
                    'waktu_tunggu_bulan' => $validated['waktu_tunggu_bulan'] ?? null,
                    'nama_tempat_kerja' => $validated['nama_tempat_kerja'] ?? null,
                    'jabatan' => $validated['jabatan'] ?? null,
                    'jenis_instansi' => $validated['jenis_instansi'] ?? null,
                    'tingkat_tempat_kerja' => $validated['tingkat_tempat_kerja'] ?? null,
                    'sertifikat_kompetensi' => $validated['sertifikat_kompetensi'] ?? null,
                    'rentang_pendapatan' => $validated['rentang_pendapatan'] ?? null,
                    'keeratan_bidang' => $validated['keeratan_bidang'] ?? null,
                    'tingkat_pendidikan_sesuai' => $validated['tingkat_pendidikan_sesuai'] ?? null,
                    'nama_usaha' => $validated['nama_usaha'] ?? null,
                    'bidang_usaha' => $validated['bidang_usaha'] ?? null,
                    'tahun_mulai_usaha' => $validated['tahun_mulai_usaha'] ?? null,
                    'jumlah_karyawan' => $validated['jumlah_karyawan'] ?? null,
                    'nama_pt_lanjut' => $validated['nama_pt_lanjut'] ?? null,
                    'prodi_lanjut' => $validated['prodi_lanjut'] ?? null,
                    'jenjang_lanjut' => $validated['jenjang_lanjut'] ?? null,
                    'sumber_biaya' => $validated['sumber_biaya'] ?? null,
                    'kompetensi' => $validated['kompetensi'],
                ]);
            }
        });

        return redirect()->route('form.success')->with('success', 'Kuisioner berhasil disubmit. Terima kasih!');
    }
}
