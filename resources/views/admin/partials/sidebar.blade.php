<div id="adminSidebar" class="sidebar-bg text-white py-3 d-flex flex-column no-print">
    <div class="d-flex align-items-center justify-content-between px-3 mb-4 mt-2 pb-2 border-bottom border-white-50 border-opacity-10">
        <div>
            <h4 class="fw-bold mb-0 tracking-wider">ADMIN PANEL</h4>
            <small class="text-white-50">Sistem Kuisioner &amp; AMI</small>
        </div>
    </div>

    <div class="px-3 mb-2 text-white-50 small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Menu Utama</div>
    <ul class="nav flex-column gap-1 mb-auto w-100">
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.dashboard') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-1x2-fill me-3 fs-5"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.sinkron') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.sinkron') }}">
                <i class="bi bi-cloud-arrow-down-fill me-3 fs-5"></i> <span>Sinkron SIMAK</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.jadwal') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.jadwal') }}">
                <i class="bi bi-people-fill me-3 fs-5"></i> <span>Data Dosen &amp; Matkul</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.laporan') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.laporan') }}">
                <i class="bi bi-journal-text me-3 fs-5"></i> <span>Laporan Hasil EDOM</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.questions.*') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.questions.index') }}">
                <i class="bi bi-ui-checks me-3 fs-5"></i> <span>Materi Kuisioner (14)</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.surveys.index') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.surveys.index') }}">
                <i class="bi bi-clipboard2-check-fill me-3 fs-5"></i> <span>Kuesioner AMI (16)</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.surveys.report') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.surveys.report') }}">
                <i class="bi bi-file-earmark-bar-graph-fill me-3 fs-5"></i> <span>Laporan AMI</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.edom-tokens.*') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.edom-tokens.index') }}">
                <i class="bi bi-key-fill me-3 fs-5"></i> <span>Token EDOM</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white {{ Route::is('admin.logs.*') ? 'active-menu' : 'sidebar-link' }} d-flex align-items-center py-3" href="{{ route('admin.logs.index') }}">
                <i class="bi bi-clock-history me-3 fs-5"></i> <span>Log Aktivitas</span>
            </a>
        </li>

        <div class="px-3 mt-4 mb-2 text-white-50 small fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Lainnya</div>
        <li class="nav-item w-100">
            <a class="nav-link text-white sidebar-link d-flex align-items-center py-3 text-warning" href="{{ route('survey.index') }}" target="_blank">
                <i class="bi bi-grid-3x3-gap-fill me-3 fs-5"></i> <span>Portal 16 Kuesioner</span>
            </a>
        </li>
        <li class="nav-item w-100">
            <a class="nav-link text-white sidebar-link d-flex align-items-center py-3 text-warning" href="{{ route('form.index') }}" target="_blank">
                <i class="bi bi-box-arrow-up-right me-3 fs-5"></i> <span>Form EDOM Mahasiswa</span>
            </a>
        </li>
        <li class="nav-item w-100 mt-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link text-white sidebar-link d-flex align-items-center w-100 text-start bg-transparent border-0 text-danger" style="opacity: 0.8; padding-top: 1rem; padding-bottom: 1rem;">
                    <i class="bi bi-box-arrow-left me-3 fs-5"></i> <span>Logout</span>
                </button>
            </form>
        </li>
    </ul>
    <div class="mt-auto pt-3 text-center text-white-50 small opacity-50">
        &copy; {{ date('Y') }} Univ Sumatera Selatan
    </div>
</div>
