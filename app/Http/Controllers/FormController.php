<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Prodi;
use App\Models\Jadwal;
use App\Models\Evaluation;
use App\Models\EdomToken;

class FormController extends Controller
{
    public function index(Request $request)
    {
        $activePeriodes = \App\Models\Periode::where('is_active', true)->pluck('name')->toArray();
        $periodeLabel = count($activePeriodes) > 0 ? implode(', ', $activePeriodes) : 'Belum Ditentukan';
        $periodeLabel = trim(str_ireplace('REGULER', '', $periodeLabel));

        $prodis = Prodi::where('unit_type', 'prodi')->orderBy('name')->get();
        $questions = \App\Models\Question::where('is_active', true)->orderBy('order_num')->get();
        $groupedQuestions = $questions->groupBy('section');
        $prefilledToken = $request->query('token');
        return view('form', compact('prodis', 'groupedQuestions', 'periodeLabel', 'prefilledToken'));
    }

    public function getJadwals($prodi_id)
    {
        $activePeriodes = \App\Models\Periode::where('is_active', true)->pluck('name')->toArray();

        $jadwals = Jadwal::with(['dosen', 'mataKuliah'])
            ->where('prodi_id', $prodi_id)
            ->when(count($activePeriodes) > 0, function($q) use ($activePeriodes) {
                return $q->whereIn('periode', $activePeriodes);
            })
            ->get()
            ->sortBy(function($jadwal) {
                return $jadwal->dosen->name ?? '';
            })
            ->values()
            ->map(function ($jadwal) {
                $mkName = $jadwal->mataKuliah->name;
                if (!empty($jadwal->mataKuliah->code) && $jadwal->mataKuliah->code !== 'N/A') {
                    $mkName .= ' (' . $jadwal->mataKuliah->code . ')';
                }
                
                return [
                    'id' => $jadwal->id,
                    'dosen' => $jadwal->dosen->name,
                    'matakuliah' => $mkName
                ];
            });

        return response()->json($jadwals);
    }

    public function submit(Request $request)
    {
        $activeQuestions = \App\Models\Question::where('is_active', true)->get();
        $rules = [
            'jadwal_id' => 'required|exists:jadwals,id',
            'nim' => 'required_without:edom_token|nullable|string|min:5|max:30|regex:/^[A-Za-z0-9.\-]+$/',
            'edom_token' => 'required_without:nim|nullable|string|max:32',
            'saran' => 'nullable|string'
        ];
        
        $skalaMaks = 4;
        $allowedValues = implode(',', array_merge(range(1, $skalaMaks), ['TB']));

        foreach ($activeQuestions as $q) {
            $rules['q_' . $q->id] = 'required|in:' . $allowedValues;
        }

        $validated = $request->validate($rules, [
            'nim.required_without' => 'Masukkan NIM atau Token EDOM sekali pakai.',
            'nim.regex' => 'Format NIM hanya boleh berisi huruf, angka, titik, atau tanda hubung.',
            'edom_token.required_without' => 'Masukkan NIM atau Token EDOM sekali pakai.',
        ]);

        $jadwalId = (int) $validated['jadwal_id'];
        $tokenInput = trim((string) ($validated['edom_token'] ?? ''));
        $nimInput = strtoupper(trim((string) ($validated['nim'] ?? '')));

        $answers = [];
        foreach ($activeQuestions as $q) {
            $rawVal = $validated['q_' . $q->id];
            $answers['q_' . $q->id] = $rawVal === 'TB' ? null : (int) $rawVal;
        }

        $errorMessage = DB::transaction(function () use ($jadwalId, $tokenInput, $nimInput, $answers, $validated) {
            if ($tokenInput !== '') {
                $tokenRecord = EdomToken::where('token', $tokenInput)
                    ->where('jadwal_id', $jadwalId)
                    ->lockForUpdate()
                    ->first();

                if (!$tokenRecord) {
                    return 'Token EDOM tidak valid untuk kelas/mata kuliah yang dipilih.';
                }
                if ($tokenRecord->used_at !== null) {
                    return 'Token EDOM ini sudah pernah digunakan.';
                }

                $nimHash = hash_hmac('sha256', 'TOKEN:' . $tokenRecord->token, (string) config('app.key'));
                $tokenRecord->update(['used_at' => now()]);
            } else {
                $nimHash = hash_hmac('sha256', 'NIM:' . $nimInput, (string) config('app.key'));

                $alreadySubmitted = Evaluation::where('jadwal_id', $jadwalId)
                    ->where('nim_hash', $nimHash)
                    ->exists();

                if ($alreadySubmitted) {
                    return 'NIM ini sudah pernah mengisi evaluasi untuk mata kuliah dan dosen tersebut.';
                }
            }

            Evaluation::create([
                'jadwal_id' => $jadwalId,
                'nim_hash' => $nimHash,
                'skala_maks' => $skalaMaks,
                'answers' => $answers,
                'saran' => $validated['saran'] ?? null,
            ]);

            return null;
        });

        if ($errorMessage !== null) {
            return redirect()->back()->withInput()->withErrors(['identitas' => $errorMessage]);
        }

        return redirect()->route('form.success')->with('success', 'Kuisioner berhasil disubmit. Terima kasih!');
    }
}
