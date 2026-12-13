<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kuesioner AMI & Akreditasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body class="py-10 px-4 min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 text-gray-800">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
            <img src="{{ asset('uss-logo.png') }}" alt="Logo Universitas Sumatera Selatan" class="h-20 mx-auto mb-3 object-contain drop-shadow-md" onerror="this.style.display='none'">
            <h2 class="text-lg md:text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-700 to-indigo-800 tracking-widest uppercase">Universitas Sumatera Selatan</h2>
        </div>

        <div class="glass-card rounded-2xl mb-6 p-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-teal-500 via-indigo-500 to-purple-500"></div>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-indigo-900 mb-2">
                        @if($activeFrequency)
                            Kuesioner {{ $activeFrequency }}
                        @else
                            Portal 16 Kuesioner AMI &amp; Akreditasi
                        @endif
                    </h1>
                    <p class="text-gray-600">
                        Kuesioner dikelompokkan berdasarkan waktu pengisian agar responden tidak bingung.
                        Periode aktif: <span class="font-semibold text-indigo-700">{{ $periodeLabel }}</span>
                    </p>
                </div>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-indigo-200 text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition shrink-0">
                    Admin Login
                </a>
            </div>

            <!-- Navigasi Link Khusus Per Kategori -->
            <div class="flex flex-wrap gap-2 mt-6 pt-5 border-t border-indigo-100">
                <a href="{{ route('survey.index') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $activeFrequency === null ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-700 border border-gray-200 hover:bg-indigo-50' }}">
                    Semua (16)
                </a>
                <a href="{{ route('survey.semester') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $activeFrequency === 'Per Semester' ? 'bg-teal-600 text-white shadow' : 'bg-white text-teal-800 border border-teal-200 hover:bg-teal-50' }}">
                    Per Semester
                </a>
                <a href="{{ route('survey.tahun') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $activeFrequency === 'Per Tahun' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-indigo-800 border border-indigo-200 hover:bg-indigo-50' }}">
                    Per Tahun
                </a>
                <a href="{{ route('survey.kegiatan') }}"
                   class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $activeFrequency === 'Per Kegiatan' ? 'bg-amber-600 text-white shadow' : 'bg-white text-amber-800 border border-amber-200 hover:bg-amber-50' }}">
                    Per Kegiatan
                </a>
            </div>
        </div>

        @php
            $sections = [
                'Per Semester' => [
                    'title' => '1. Kuesioner Per Semester',
                    'subtitle' => 'Diisi setiap akhir semester berjalan (perkuliahan, bimbingan, dan praktikum/IT).',
                    'route' => route('survey.semester'),
                    'border' => 'border-l-teal-500',
                    'badge' => 'bg-teal-100 text-teal-800',
                    'text' => 'text-teal-700',
                    'include_edom' => true,
                ],
                'Per Tahun' => [
                    'title' => '2. Kuesioner Per Tahun',
                    'subtitle' => 'Diisi rutin 1 kali per tahun akademik (layanan, SDM, VMTS, tracer study, pengguna lulusan, mitra).',
                    'route' => route('survey.tahun'),
                    'border' => 'border-l-indigo-500',
                    'badge' => 'bg-indigo-100 text-indigo-800',
                    'text' => 'text-indigo-700',
                    'include_edom' => false,
                ],
                'Per Kegiatan' => [
                    'title' => '3. Kuesioner Per Kegiatan',
                    'subtitle' => 'Diisi saat kegiatan selesai dilaksanakan (MBKM/Magang/KKN atau peninjauan kurikulum).',
                    'route' => route('survey.kegiatan'),
                    'border' => 'border-l-amber-500',
                    'badge' => 'bg-amber-100 text-amber-800',
                    'text' => 'text-amber-700',
                    'include_edom' => false,
                ],
            ];
        @endphp

        <div class="space-y-10">
            @foreach($sections as $freqKey => $meta)
                @if($activeFrequency === null || $activeFrequency === $freqKey)
                    @php $items = $groupedSurveys[$freqKey] ?? collect(); @endphp
                    <section>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                            <div>
                                <h2 class="text-xl font-extrabold text-gray-900">{{ $meta['title'] }}</h2>
                                <p class="text-sm text-gray-600">{{ $meta['subtitle'] }}</p>
                            </div>
                            <a href="{{ $meta['route'] }}" class="text-xs font-semibold {{ $meta['text'] }} bg-white/80 px-3 py-1.5 rounded-lg border border-gray-200 hover:underline self-start sm:self-auto">
                                Link Khusus: {{ $meta['route'] }}
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @if($meta['include_edom'])
                                <a href="{{ route('form.index') }}" class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all border-l-4 border-l-teal-500 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800">IS-USS-26-01 • Per Semester</span>
                                            <span class="text-xs font-semibold text-gray-400">#1 • Mahasiswa</span>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Evaluasi Dosen oleh Mahasiswa (EDOM)</h3>
                                        <p class="text-sm text-gray-600 mb-4">Instrumen penilaian kinerja dosen dalam perkuliahan per program studi dan mata kuliah.</p>
                                    </div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-bold text-teal-700">Isi Kuesioner EDOM &rarr;</span>
                                        <span class="text-xs text-gray-400">{{ url('/') }}</span>
                                    </div>
                                </a>
                            @endif

                            @foreach($items as $survey)
                                <a href="{{ route('survey.show', $survey->slug) }}" class="glass-card rounded-2xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all border-l-4 {{ $meta['border'] }} flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $meta['badge'] }}">{{ $survey->kode_instrumen ? $survey->kode_instrumen . ' • ' : '' }}{{ $survey->frequency }}</span>
                                            <span class="text-xs font-semibold text-gray-400">#{{ $survey->order_num }} • {{ $survey->target_respondent }}</span>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $survey->title }}</h3>
                                        <p class="text-sm text-gray-600 mb-4">{{ $survey->description }}</p>
                                    </div>
                                    <div class="flex items-center justify-between text-sm gap-2">
                                        <span class="font-bold {{ $meta['text'] }} shrink-0">Isi Kuesioner &rarr;</span>
                                        <span class="text-xs text-gray-400 truncate">/kuesioner/{{ $survey->slug }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>

        <div class="text-center mt-12 mb-4 text-sm text-gray-400 font-medium">
            &copy; {{ date('Y') }} Sistem Penjaminan Mutu Internal (SPMI) &amp; Kuisioner. All rights reserved.
        </div>
    </div>
</body>
</html>
