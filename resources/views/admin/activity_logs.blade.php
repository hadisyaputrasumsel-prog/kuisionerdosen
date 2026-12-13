<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas Admin</title>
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
        <h3 class="fw-bold mb-1">Log Aktivitas Sistem</h3>
        <p class="text-muted small mb-4">Riwayat perubahan butir, status instrumen, dan pembuatan token EDOM</p>

        <div class="card shadow-sm border-0">
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Objek</th>
                            <th>Detail</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap small">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td class="small">{{ $log->subject_type }} #{{ $log->subject_id }}</td>
                            <td class="small"><code>{{ json_encode($log->details) }}</code></td>
                            <td class="small text-muted">{{ $log->ip_address }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
</body>
</html>
