<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\EdomToken;
use App\Models\Jadwal;
use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminOperationsController extends Controller
{
    public function activityLogs()
    {
        $user = Auth::user();
        if ($user && !$user->hasRole('super_admin', 'admin_lpma')) {
            abort(403, 'Hanya Super Admin atau Admin LPMA yang dapat melihat log aktivitas.');
        }

        $logs = ActivityLog::with('user')->orderByDesc('id')->paginate(50);
        return view('admin.activity_logs', compact('logs'));
    }

    public function edomTokens(Request $request)
    {
        $activePeriodes = Periode::where('is_active', true)->pluck('name')->toArray();
        $jadwals = Jadwal::with(['prodi', 'dosen', 'mataKuliah'])
            ->when(count($activePeriodes) > 0, fn ($q) => $q->whereIn('periode', $activePeriodes))
            ->orderByDesc('id')
            ->get();

        $selectedJadwalId = $request->input('jadwal_id', $jadwals->first()?->id);
        $tokens = collect();
        if ($selectedJadwalId) {
            $tokens = EdomToken::where('jadwal_id', $selectedJadwalId)
                ->orderByDesc('id')
                ->get();
        }

        return view('admin.edom_tokens', compact('jadwals', 'selectedJadwalId', 'tokens'));
    }

    public function generateEdomTokens(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'jumlah' => 'required|integer|min:1|max:200',
        ]);

        $created = 0;
        for ($i = 0; $i < (int) $validated['jumlah']; $i++) {
            do {
                $token = strtoupper(Str::random(10));
            } while (EdomToken::where('token', $token)->exists());

            EdomToken::create([
                'jadwal_id' => $validated['jadwal_id'],
                'token' => $token,
            ]);
            $created++;
        }

        ActivityLog::record('edom_token.generate', 'Jadwal', (int) $validated['jadwal_id'], [
            'jumlah' => $created,
        ]);

        return redirect()->route('admin.edom-tokens.index', ['jadwal_id' => $validated['jadwal_id']])
            ->with('success', "{$created} token EDOM sekali pakai berhasil dibuat.");
    }
}
