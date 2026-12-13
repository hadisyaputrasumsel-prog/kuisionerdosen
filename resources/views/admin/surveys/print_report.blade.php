<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $pdfTitle }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 12px; color: #1f2937; }
        @media print {
            .no-print { display: none !important; }
            @page { size: A4; margin: 15mm; }
        }
    </style>
</head>
<body class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <span class="text-muted small">Nama file PDF disarankan: <code>{{ $pdfTitle }}.pdf</code></span>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="border-bottom pb-3 mb-3">
        <div class="fw-bold text-uppercase text-primary small">Lembaga Penjaminan Mutu dan Akreditasi (LPMA) — Universitas Sumatera Selatan</div>
        <h4 class="fw-bold mb-1">{{ $selectedSurvey?->kode_instrumen ?? 'IS-USS-26' }} — {{ $selectedSurvey?->title }}</h4>
        <div class="small text-muted">
            Periode: <strong>{{ $selectedPeriode }}</strong> |
            Unit / Prodi: <strong>{{ $selectedUnitName }}</strong> |
            Versi Instrumen: <strong>Rev. {{ str_pad((string) ($selectedSurvey?->version ?? 1), 2, '0', STR_PAD_LEFT) }}</strong> |
            Total Responden: <strong>{{ $responses->count() }}</strong>
        </div>
    </div>

    @if(!empty($privacyRestricted))
        <div class="alert alert-warning">
            Rincian laporan tidak ditampilkan karena jumlah responden di bawah 5 atau akses dibatasi untuk perlindungan data pribadi.
        </div>
    @else
        @if(!empty($hasLegacyScale5))
            <div class="alert alert-info py-2 small">
                Catatan: Data periode lama memakai skala 1–5 dan telah dikonversi secara linear ke skala 4. Jawaban TB tidak dihitung.
            </div>
        @endif

        <div class="row g-2 mb-3">
            <div class="col-4">
                <div class="border rounded p-2">
                    <div class="text-muted small">Skor Rata-rata (Skala 4)</div>
                    <div class="fs-5 fw-bold">{{ $overallMean }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded p-2">
                    <div class="text-muted small">Persentase Puas (3 &amp; 4)</div>
                    <div class="fs-5 fw-bold">{{ $overallPct }}%</div>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded p-2">
                    <div class="text-muted small">Kategori Mutu</div>
                    <div class="fs-5 fw-bold">{{ $overallCategory }}</div>
                </div>
            </div>
        </div>

        <h6 class="fw-bold mt-3">Skor per Butir Pertanyaan</h6>
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Butir Pertanyaan</th>
                    <th class="text-center" style="width: 55px;">n</th>
                    <th class="text-center" style="width: 55px;">TB</th>
                    <th class="text-center" style="width: 80px;">Rata-rata</th>
                    <th class="text-center" style="width: 80px;">% Puas</th>
                    <th class="text-center" style="width: 100px;">Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questionStats as $i => $qs)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><small class="text-muted d-block">{{ $qs['section'] }}</small>{{ $qs['question_text'] }}</td>
                    <td class="text-center">{{ $qs['count'] }}</td>
                    <td class="text-center">{{ $qs['tb_count'] }}</td>
                    <td class="text-center fw-bold">{{ $qs['mean'] }}</td>
                    <td class="text-center">{{ $qs['pct'] }}%</td>
                    <td class="text-center">{{ $qs['category'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($sarans->isNotEmpty())
        <h6 class="fw-bold mt-4">Saran / Masukan Terbuka</h6>
        <ul class="small">
            @foreach($sarans as $s)
                <li>{{ $s->saran }}</li>
            @endforeach
        </ul>
        @endif

        <h6 class="fw-bold mt-4">Rencana Tindak Lanjut (RTL)</h6>
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th style="width: 35%;">Temuan / Aspek Perlu Peningkatan</th>
                    <th style="width: 35%;">Rencana Tindak Lanjut</th>
                    <th style="width: 15%;">Penanggung Jawab</th>
                    <th style="width: 15%;">Target Waktu</th>
                </tr>
            </thead>
            <tbody>
                <tr><td style="height: 45px;"></td><td></td><td></td><td></td></tr>
                <tr><td style="height: 45px;"></td><td></td><td></td><td></td></tr>
            </tbody>
        </table>
    @endif
</body>
</html>
