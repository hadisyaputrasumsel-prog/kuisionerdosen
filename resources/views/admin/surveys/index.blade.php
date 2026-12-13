<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kuesioner AMI & Akreditasi</title>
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
    </style>
</head>
<body>
<div class="d-flex flex-column flex-lg-row" style="min-height: 100vh;">
    @include('admin.partials.sidebar')

    <div id="mainContent" class="flex-grow-1 bg-light p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">Kuesioner AMI &amp; Akreditasi (16 Instrumen)</h2>
                <small class="text-muted">Kelola pertanyaan kuesioner (Skala 1–4 + TB sesuai standar SPMI 2026)</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('survey.index') }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Portal Kuesioner
                </a>
                <a href="{{ route('admin.surveys.report') }}" class="btn btn-primary">
                    <i class="bi bi-bar-chart-fill me-1"></i> Laporan AMI
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold py-3">Daftar Kuesioner (#2 – #16)</div>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('admin.questions.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center bg-light">
                            <span><strong>#1. EDOM (Evaluasi Dosen)</strong><br><small class="text-muted">Per Semester • Kelola di Materi Kuisioner</small></span>
                            <span class="badge bg-secondary">EDOM</span>
                        </a>
                        @foreach($surveys as $s)
                            <a href="{{ route('admin.surveys.index', ['survey_id' => $s->id]) }}"
                               class="list-group-item list-group-item-action {{ $selectedSurvey && $selectedSurvey->id === $s->id ? 'active' : '' }}">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="fw-semibold small">#{{ $s->order_num }}. {{ $s->title }}</div>
                                    <span class="badge {{ $selectedSurvey && $selectedSurvey->id === $s->id ? 'bg-light text-dark' : 'bg-primary' }}">
                                        {{ $s->responses_count }} resp
                                    </span>
                                </div>
                                <small class="{{ $selectedSurvey && $selectedSurvey->id === $s->id ? 'text-white-50' : 'text-muted' }}">
                                    {{ $s->frequency }} • {{ $s->questions_count }} soal
                                </small>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                @if($selectedSurvey)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="badge bg-info text-dark mb-1">{{ $selectedSurvey->frequency }}</span>
                                <span class="badge bg-secondary mb-1">{{ $selectedSurvey->target_respondent }}</span>
                                <h4 class="fw-bold mb-1">#{{ $selectedSurvey->order_num }}. {{ $selectedSurvey->title }}</h4>
                                <p class="text-muted small mb-0">{{ $selectedSurvey->description }}</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('survey.show', $selectedSurvey->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Form
                                </a>
                                <a href="{{ route('admin.surveys.report', ['survey_id' => $selectedSurvey->id]) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                                </a>
                                <form action="{{ route('admin.surveys.toggle', $selectedSurvey->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $selectedSurvey->is_active ? 'btn-outline-success' : 'btn-outline-secondary' }}">
                                        {{ $selectedSurvey->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tambah Pertanyaan -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold">Tambah Pertanyaan Baru</div>
                    <div class="card-body">
                        <form action="{{ route('admin.surveys.questions.store', $selectedSurvey->id) }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Aspek / Bagian</label>
                                <input type="text" name="section" class="form-control" placeholder="Misal: A. KEANDALAN & DAYA TANGGAP" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Urutan</label>
                                <input type="number" name="order_num" class="form-control" value="{{ $selectedSurvey->questions->count() + 1 }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Teks Pertanyaan</label>
                                <textarea name="question_text" rows="2" class="form-control" required placeholder="Tuliskan butir pertanyaan..."></textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="new_active" checked>
                                    <label class="form-check-label small" for="new_active">Aktif</label>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm px-4">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Pertanyaan -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">Daftar Pertanyaan ({{ $selectedSurvey->questions->count() }})</div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Aspek &amp; Pertanyaan</th>
                                    <th width="90">Status</th>
                                    <th width="130">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($selectedSurvey->questions as $q)
                                <tr>
                                    <td>{{ $q->order_num }}</td>
                                    <td>
                                        <span class="badge bg-light text-primary border mb-1">{{ $q->section }}</span>
                                        <div class="small">{{ $q->question_text }}</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $q->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $q->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.surveys.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</body>
</html>
