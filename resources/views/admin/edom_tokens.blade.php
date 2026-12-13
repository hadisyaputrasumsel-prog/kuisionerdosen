<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Token EDOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar-bg { background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%); width: 280px; min-height: 100vh; }
        .sidebar-link { transition: 0.2s; border-left: 4px solid transparent; border-radius: 0 8px 8px 0; margin-right: 1rem; }
        .active-menu { background-color: rgba(255,255,255,0.2) !important; font-weight: bold; border-left: 4px solid #fff !important; border-radius: 0 8px 8px 0; margin-right: 1rem; }
    </style>
</head>
<body>
<div class="d-flex">
    @include('admin.partials.sidebar')
    <div class="flex-grow-1 p-4">
        <h3 class="fw-bold mb-1">Token EDOM Sekali Pakai (IS-USS-26-01)</h3>
        <p class="text-muted small mb-4">Buat token unik per kelas agar mahasiswa hanya dapat mengisi sekali tanpa menyimpan identitas di laporan.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form action="{{ route('admin.edom-tokens.generate') }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-7">
                        <label class="form-label fw-bold">Pilih Kelas / Jadwal</label>
                        <select name="jadwal_id" class="form-select" required onchange="window.location='{{ route('admin.edom-tokens.index') }}?jadwal_id='+this.value">
                            @foreach($jadwals as $j)
                                <option value="{{ $j->id }}" {{ (string) $selectedJadwalId === (string) $j->id ? 'selected' : '' }}>
                                    [{{ $j->prodi?->name }}] {{ $j->mataKuliah?->name }} — {{ $j->dosen?->name }} ({{ $j->periode }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Jumlah Token</label>
                        <input type="number" name="jumlah" value="30" min="1" max="200" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="bi bi-key-fill me-1"></i> Generate Token
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Token</th>
                            <th>Tautan Langsung</th>
                            <th>Status</th>
                            <th>Dipakai Pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tokens as $t)
                        <tr>
                            <td><code class="fw-bold">{{ $t->token }}</code></td>
                            <td class="small"><code>{{ route('form.index', ['token' => $t->token]) }}</code></td>
                            <td>
                                @if($t->used_at)
                                    <span class="badge bg-secondary">Sudah Dipakai</span>
                                @else
                                    <span class="badge bg-success">Tersedia</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $t->used_at?->format('Y-m-d H:i:s') ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada token untuk kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
