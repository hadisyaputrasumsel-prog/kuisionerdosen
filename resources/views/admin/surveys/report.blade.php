<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kuesioner AMI & Akreditasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar-bg { background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%); }
        .sidebar-link { transition: 0.2s; border-left: 4px solid transparent; border-radius: 0 8px 8px 0; margin-right: 1rem; }
        .sidebar-link:hover { background-color: rgba(255,255,255,0.1); border-left-color: rgba(255,255,255,0.5); }
        .active-menu { background-color: rgba(255,255,255,0.2) !important; font-weight: bold; border-left: 4px solid #fff !important; border-radius: 0 8px 8px 0; margin-right: 1rem; }
        #adminSidebar { width: 280px; position: fixed; height: 100vh; overflow-y: auto; z-index: 1050; left: 0; top: 0; }
        #mainContent { margin-left: 280px; min-height: 100vh; width: calc(100% - 280px); }
        @media (max-width: 991.98px) { #adminSidebar { position: static; width: 100%; height: auto; } #mainContent { margin-left: 0; width: 100%; } }
        @media print {
            .no-print, #adminSidebar { display: none !important; }
            #mainContent { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body>
<div class="d-flex flex-column flex-lg-row" style="min-height: 100vh;">
    @include('admin.partials.sidebar')

    <div id="mainContent" class="flex-grow-1 bg-light p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2 no-print">
            <div>
                <h2 class="fw-bold text-dark mb-0">Laporan Hasil Kuesioner AMI &amp; Akreditasi</h2>
                <small class="text-muted">Rekapitulasi skor (Skala 1–4 + TB), persentase puas, dan saran untuk bukti AMI / RTM</small>
            </div>
            <button onclick="window.print()" class="btn btn-dark">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>

        <!-- Filter -->
        <div class="card shadow-sm border-0 mb-4 no-print">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.surveys.report') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Pilih Jenis Kuesioner</label>
                        <select name="survey_id" class="form-select" onchange="this.form.submit()">
                            @foreach($surveys as $s)
                                <option value="{{ $s->id }}" {{ $selectedSurvey && $selectedSurvey->id === $s->id ? 'selected' : '' }}>
                                    #{{ $s->order_num }}. {{ $s->title }} ({{ $s->frequency }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Periode</label>
                        <select name="periode" class="form-select">
                            <option value="">-- Semua Periode --</option>
                            @foreach($periodes as $p)
                                <option value="{{ $p }}" {{ request('periode') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Program Studi / Unit</label>
                        <select name="prodi_id" class="form-select">
                            <option value="">-- Semua Prodi / Unit --</option>
                            @foreach($prodis as $prodi)
                                <option value="{{ $prodi->id }}" {{ request('prodi_id') == $prodi->id ? 'selected' : '' }}>{{ $prodi->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedSurvey)
        <!-- Header Cetak -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <span class="badge bg-dark mb-2">{{ $selectedSurvey->kode_instrumen ?? 'IS-USS-26' }} • Rev. {{ str_pad((string) ($selectedSurvey->version ?? 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="badge bg-primary mb-2">{{ $selectedSurvey->frequency }} • {{ $selectedSurvey->target_respondent }}</span>
                        <h4 class="fw-bold mb-1">{{ $selectedSurvey->title }}</h4>
                        <p class="text-muted small mb-0">
                            Periode: <strong>{{ request('periode') ?: 'Semua Periode' }}</strong> |
                            Prodi/Unit: <strong>{{ request('prodi_id') ? ($prodis->firstWhere('id', request('prodi_id'))->name ?? '-') : 'Semua' }}</strong>
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Total Responden</div>
                        <div class="fs-3 fw-bold text-primary">{{ $responses->count() }}</div>
                        @if($responseRate !== null)
                            <div class="small text-muted">
                                Tingkat Respons: <strong class="{{ ($selectedSurvey->min_response_pct && $responseRate < $selectedSurvey->min_response_pct) ? 'text-danger' : 'text-success' }}">{{ $responseRate }}%</strong>
                                (Target {{ $selectedSurvey->target_populasi }} responden{{ $selectedSurvey->min_response_pct ? ', min ' . $selectedSurvey->min_response_pct . '%' : '' }})
                            </div>
                        @endif
                        <div class="mt-2 d-flex gap-2 justify-content-end flex-wrap no-print">
                            <a href="{{ route('admin.surveys.export-csv', request()->query()) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
                            </a>
                            <a href="{{ route('admin.surveys.print', request()->query()) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                            </a>
                            <form action="{{ route('admin.surveys.send-amira', request()->query()) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-cloud-upload me-1"></i> Kirim ke Bank Dokumen AMIRA
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($privacyRestricted))
        <div class="alert alert-warning border-0 shadow-sm mb-4">
            <i class="bi bi-shield-lock-fill me-1"></i> <strong>Perlindungan Data Pribadi:</strong> Rincian laporan untuk kelompok/unit dengan jumlah responden di bawah 5 (atau instrumen sensitif PPKPT bagi non-LPMA) tidak ditampilkan secara rinci untuk menjaga anonimitas responden.
        </div>
        @endif

        @if(!empty($tracerStats))
        <!-- Ringkasan Indikator Tracer Study (IS-04) -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold text-primary">
                <i class="bi bi-mortarboard-fill me-2"></i> Ringkasan Indikator Tracer Study (IS-04) — Data Agregat
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Rata-rata Waktu Tunggu</div>
                            <div class="fs-4 fw-bold text-dark">{{ $tracerStats['avg_waktu_tunggu'] }} bulan</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Kesesuaian Bidang Kerja</div>
                            <div class="fs-4 fw-bold text-success">{{ $tracerStats['pct_kesesuaian_bidang'] }}%</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Wirausaha</div>
                            <div class="fs-4 fw-bold text-info">{{ $tracerStats['pct_wirausaha'] }}%</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <div class="text-muted small">Responden Tracer Terstruktur</div>
                            <div class="fs-4 fw-bold text-primary">{{ $tracerStats['total'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <strong>Sebaran Tingkat Tempat Kerja:</strong>
                        Lokal: <span class="badge bg-secondary">{{ $tracerStats['tingkat']['lokal'] }}</span>
                        Nasional: <span class="badge bg-primary">{{ $tracerStats['tingkat']['nasional'] }}</span>
                        Multinasional: <span class="badge bg-success">{{ $tracerStats['tingkat']['multinasional'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Status Lulusan:</strong>
                        Bekerja ({{ $tracerStats['status_counts']['bekerja'] }}),
                        Wirausaha ({{ $tracerStats['status_counts']['wirausaha'] }}),
                        Studi Lanjut ({{ $tracerStats['status_counts']['studi_lanjut'] }}),
                        Mencari Kerja ({{ $tracerStats['status_counts']['mencari_kerja'] }}),
                        Lainnya ({{ $tracerStats['status_counts']['belum_memungkinkan'] }})
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Ringkasan Skor -->
        @if(!empty($hasLegacyScale5))
        <div class="alert alert-info border-0 shadow-sm mb-3">
            <i class="bi bi-info-circle-fill me-1"></i> <strong>Catatan Konversi Skala:</strong> Data periode lama memakai skala 1–5 dan telah dikonversi secara linear ke skala 4 (<code>nilai4 = 1 + (nilai5 - 1) × 3/4</code>). Jawaban <code>TB</code> tidak dihitung dalam rata-rata maupun persentase puas.
        </div>
        @endif
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Rata-rata Skor (Skala 1–4)</div>
                        <div class="fs-2 fw-bold text-dark">{{ $overallMean }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Persentase Puas (Skor 3 &amp; 4)</div>
                        <div class="fs-2 fw-bold text-success">{{ $overallPct }}%</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">Kategori Mutu</div>
                        <div class="fs-3 fw-bold text-primary">{{ $overallCategory }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekap Per Aspek -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">Rekapitulasi Skor per Aspek</div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Aspek / Dimensi</th>
                            <th class="text-center" width="130">Rata-rata (1–4)</th>
                            <th class="text-center" width="140">Kepuasan (%)</th>
                            <th class="text-center" width="160">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sectionStats as $sec)
                        <tr>
                            <td class="fw-semibold">{{ $sec['section'] }}</td>
                            <td class="text-center fw-bold">{{ $sec['mean'] }}</td>
                            <td class="text-center">{{ $sec['pct'] }}%</td>
                            <td class="text-center"><span class="badge bg-info text-dark">{{ $sec['category'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rekap Per Butir Pertanyaan -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">Rekapitulasi per Butir Pertanyaan</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Aspek &amp; Pertanyaan</th>
                            <th class="text-center" width="100">Respon</th>
                            <th class="text-center" width="120">Rata-rata</th>
                            <th class="text-center" width="120">Kepuasan</th>
                            <th class="text-center" width="150">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questionStats as $i => $qs)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <small class="text-primary fw-semibold d-block">{{ $qs['section'] }}</small>
                                {{ $qs['question_text'] }}
                            </td>
                            <td class="text-center">{{ $qs['count'] }}</td>
                            <td class="text-center fw-bold">{{ $qs['mean'] }}</td>
                            <td class="text-center">{{ $qs['pct'] }}%</td>
                            <td class="text-center">
                                <span class="badge {{ $qs['mean'] >= 3.41 ? 'bg-success' : ($qs['mean'] > 0 ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $qs['category'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Saran & Masukan -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Saran &amp; Masukan Responden ({{ $sarans->count() }})</div>
            <div class="card-body">
                @if($sarans->isEmpty())
                    <p class="text-muted mb-0">Belum ada saran/masukan tertulis untuk filter ini.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($sarans as $s)
                        <li class="list-group-item px-0">
                            <div class="small text-muted mb-1">
                                <strong>{{ $s->respondent_name ?: 'Anonim' }}</strong> ({{ $s->respondent_role }}) •
                                {{ $s->prodi->name ?? 'Umum' }} • Periode {{ $s->periode }}
                            </div>
                            <div>{{ $s->saran }}</div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
</body>
</html>
