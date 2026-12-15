<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <style>
        body {
            background-color: #525659;
            display: flex;
            justify-content: center;
            font-family: 'Times New Roman', Times, serif;
        }
        .book-container {
            width: 100%;
            max-width: 21cm; /* A4 width */
        }
        .page {
            box-sizing: border-box;
            background: white;
            width: 21cm;
            min-height: 29.7cm; /* A4 height */
            padding: 2.5cm;
            margin: 2cm auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            position: relative;
            page-break-inside: avoid;
        }
        .controls {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .chapter-title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .content-text {
            text-align: justify;
            line-height: 1.4 !important;
            font-size: 11.5pt;
        }
        .content-text p {
            margin-top: 0 !important;
            margin-bottom: 0.45rem !important;
            orphans: 3 !important;
            widows: 3 !important;
        }
        .content-text p:empty {
            display: none !important;
        }
        
        /* Single-page sections (Lembar Pengesahan, Kata Pengantar, Bab I) & signature protection */
        .single-page-content,
        .kata-pengantar-page,
        .bab1-page {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .signature-block {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        
        /* Formating for tables created from TinyMCE */
        .content-text table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .content-text th, .content-text td {
            border: 1px solid #000;
            padding: 8px;
        }
        
        /* Cover specific styling */
        .page.cover-page {
            box-sizing: border-box !important;
            background: white !important;
            width: 21cm !important;
            height: 29.65cm !important;
            min-height: 29.65cm !important;
            max-height: 29.65cm !important;
            padding: 0 !important;
            margin: 2cm auto !important;
            box-shadow: 0 0 10px rgba(0,0,0,0.5) !important;
            position: relative !important;
            page-break-inside: avoid !important;
            page-break-after: always !important;
            overflow: hidden !important;
            font-family: 'Times New Roman', Times, serif !important;
            color: #000 !important;
        }
        .cover-header {
            position: absolute !important;
            top: 3.8cm !important;
            left: 3cm !important;
            right: 3cm !important;
            width: calc(21cm - 6cm) !important;
            text-align: center !important;
        }
        .cover-title {
            font-size: 14pt !important;
            font-weight: bold !important;
            line-height: 1.4 !important;
            margin-bottom: 6px !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            text-align: center !important;
        }
        .cover-subtitle {
            font-size: 12pt !important;
            font-weight: bold !important;
            line-height: 1.4 !important;
            margin-bottom: 22px !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            text-align: center !important;
        }
        .cover-meta {
            font-size: 12pt !important;
            font-weight: bold !important;
            line-height: 1.45 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            text-align: center !important;
        }
        .cover-meta-item {
            margin-bottom: 4px !important;
        }
        .cover-logo-wrapper {
            position: absolute !important;
            top: 55% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            text-align: center !important;
            width: auto !important;
        }
        .cover-logo {
            width: auto !important;
            max-width: 170px !important;
            max-height: 170px !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 auto !important;
        }
        .cover-logo-placeholder {
            height: 150px !important;
            width: 150px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 2px dashed #999 !important;
            border-radius: 6px !important;
            margin: 0 auto !important;
        }
        .cover-footer {
            position: absolute !important;
            bottom: 4.5cm !important;
            left: 3cm !important;
            right: 3cm !important;
            width: calc(21cm - 6cm) !important;
            text-align: center !important;
            font-size: 14pt !important;
            font-weight: bold !important;
            line-height: 1.4 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
        }

        /* Ensure uploaded cover fills the A4 box on screen */
        #cover-page-wrapper {
            height: 29.7cm;
            padding: 0;
            overflow: hidden;
        }
        #cover-page-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        /* Table styling for book */
        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10pt;
        }
        .book-table th, .book-table td {
            border: 1px solid #000;
            padding: 6px;
        }
        .book-table th {
            text-align: center;
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            html, body {
                background: white !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 21cm !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .controls {
                display: none !important;
            }
            .book-container {
                max-width: none !important;
                width: 21cm !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            /* Content pages in print: exactly 21cm wide, 2.5cm margins all around */
            .page {
                box-sizing: border-box !important;
                background: white !important;
                width: 21cm !important;
                min-height: 29.7cm !important;
                margin: 0 !important;
                padding: 2.5cm !important;
                box-shadow: none !important;
                page-break-after: always !important;
                page-break-inside: auto !important;
                position: relative !important;
                overflow: visible !important;
            }
            .page:last-child {
                page-break-after: auto !important;
            }

            .content-text {
                text-align: justify;
                line-height: 1.4 !important;
                font-size: 11.5pt !important;
            }
            .content-text p {
                margin-top: 0 !important;
                margin-bottom: 0.45rem !important;
                orphans: 3 !important;
                widows: 3 !important;
            }
            .content-text p:empty {
                display: none !important;
            }

            /* Single-page sections in print: guaranteed single page & non-breaking content */
            .single-page-content,
            .kata-pengantar-page,
            .bab1-page {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                page-break-after: always !important;
            }
            .signature-block {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* Default cover page in print: full A4 page, no extra printer margins */
            .page.cover-page {
                box-sizing: border-box !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 21cm !important;
                height: 29.7cm !important;
                min-height: 29.7cm !important;
                max-height: 29.7cm !important;
                page-break-inside: avoid !important;
                page-break-after: always !important;
                overflow: hidden !important;
                position: relative !important;
                background: white !important;
                box-shadow: none !important;
                display: block !important;
                font-family: 'Times New Roman', Times, serif !important;
                color: #000 !important;
            }
            .cover-header {
                position: absolute !important;
                top: 3.8cm !important;
                left: 3cm !important;
                right: 3cm !important;
                width: calc(21cm - 6cm) !important;
                text-align: center !important;
            }
            .cover-title {
                font-size: 14pt !important;
                font-weight: bold !important;
                line-height: 1.4 !important;
                margin-bottom: 6px !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
                text-align: center !important;
            }
            .cover-subtitle {
                font-size: 12pt !important;
                font-weight: bold !important;
                line-height: 1.4 !important;
                margin-bottom: 22px !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
                text-align: center !important;
            }
            .cover-meta {
                font-size: 12pt !important;
                font-weight: bold !important;
                line-height: 1.45 !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
                text-align: center !important;
            }
            .cover-meta-item {
                margin-bottom: 4px !important;
            }
            .cover-logo-wrapper {
                position: absolute !important;
                top: 55% !important;
                left: 50% !important;
                transform: translate(-50%, -50%) !important;
                text-align: center !important;
                width: auto !important;
            }
            .cover-logo {
                width: auto !important;
                max-width: 170px !important;
                max-height: 170px !important;
                object-fit: contain !important;
                display: block !important;
                margin: 0 auto !important;
            }
            .cover-footer {
                position: absolute !important;
                bottom: 4.5cm !important;
                left: 3cm !important;
                right: 3cm !important;
                width: calc(21cm - 6cm) !important;
                text-align: center !important;
                font-size: 14pt !important;
                font-weight: bold !important;
                line-height: 1.4 !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
            }

            /* Fix full-image cover overflow in print */
            #cover-page-wrapper {
                box-sizing: border-box !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 21cm !important;
                height: 29.7cm !important;
                min-height: 29.7cm !important;
                max-height: 29.7cm !important;
                page-break-after: always !important;
                page-break-inside: avoid !important;
                overflow: hidden !important;
            }
            #cover-page-img {
                height: 100% !important;
                width: 100% !important;
                object-fit: cover !important;
            }
        }
    </style>
</head>
<body>

<div class="controls">
    <button onclick="window.print()" class="btn btn-primary shadow-lg btn-lg mb-2 d-block w-100">
        <i class="bi bi-printer"></i> Cetak Laporan
    </button>
    <a href="{{ route('admin.laporan') }}" class="btn btn-light shadow-lg btn-lg d-block w-100">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="book-container">

    @php
        $tipeCover = $config['tipe_cover'] ?? (!empty($config['cover']) ? 'full' : 'standard');
    @endphp

    @if($tipeCover === 'full' && !empty($config['cover']))
    <div class="page cover-full-page" id="cover-page-wrapper">
        <img src="{{ asset($config['cover']) }}" alt="Cover Full" id="cover-page-img">
    </div>
    @else
    <div class="page cover-page">
        <div class="cover-header">
            <div class="cover-title">LAPORAN HASIL SURVEY KEPUASAN MAHASISWA</div>
            <div class="cover-subtitle">TERHADAP DOSEN DALAM PENGAJARAN</div>
            
            <div class="cover-meta">
                <div class="cover-meta-item">
                    SEMESTER {{ strtoupper($semester ?? '') }} TAHUN AKADEMIK {{ $tahunAkademik ?? '' }}
                </div>
                
                @if(request('prodi_id'))
                    <div class="cover-meta-item">
                        PROGRAM STUDI {{ strtoupper($prodis->firstWhere('id', request('prodi_id'))->name ?? '') }}
                    </div>
                @else
                    <div class="cover-meta-item">
                        TINGKAT UNIVERSITAS
                    </div>
                @endif
            </div>
        </div>

        <div class="cover-logo-wrapper">
            @if(!empty($config['cover']))
                <img src="{{ asset($config['cover']) }}" alt="Logo / Sampul" class="cover-logo">
            @else
                <!-- Placeholder if no cover uploaded -->
                <div class="cover-logo-placeholder">
                    <span class="text-muted fw-bold">[Logo Kampus]</span>
                </div>
            @endif
        </div>

        <div class="cover-footer">
            UNIVERSITAS SUMATERA SELATAN<br>
            TAHUN {{ $coverYear ?? date('Y') }}
        </div>
    </div>
    @endif

    <!-- LEMBAR PENGESAHAN -->
    @if(!empty($lembarPengesahanContent ?? $config['lembar_pengesahan'] ?? null))
    <div class="page single-page-content">
        <div class="chapter-title">LEMBAR PENGESAHAN</div>
        <div class="content-text">{!! $lembarPengesahanContent ?? $config['lembar_pengesahan'] !!}</div>
    </div>
    @endif

    <!-- KATA PENGANTAR -->
    @if(!empty($kataPengantarContent ?? $config['kata_pengantar'] ?? null))
    <div class="page kata-pengantar-page">
        <div class="chapter-title">KATA PENGANTAR</div>
        <div class="content-text">{!! $kataPengantarContent ?? $config['kata_pengantar'] !!}</div>
    </div>
    @endif

    <!-- DAFTAR ISI -->
    <div class="page single-page-content">
        <div class="chapter-title">DAFTAR ISI</div>
        <div class="content-text" id="auto-toc">
            <!-- Auto TOC injected via JS -->
        </div>
    </div>

    <!-- BAB I -->
    @if(!empty($bab1Content ?? $config['bab1'] ?? null))
    <div class="page bab1-page">
        <div class="chapter-title">BAB I<br>PENDAHULUAN</div>
        <div class="content-text">{!! $bab1Content ?? $config['bab1'] !!}</div>
    </div>
    @endif

    <!-- BAB II -->
    @if(!empty($bab2Content ?? $config['bab2'] ?? null))
    <div class="page">
        <div class="chapter-title">BAB II<br>METODE EVALUASI</div>
        <div class="content-text">{!! $bab2Content ?? $config['bab2'] !!}</div>
    </div>
    @endif

    <!-- BAB III & TABLE -->
    <div class="page">
        <div class="chapter-title">BAB III<br>HASIL EVALUASI</div>
        @php
            $bab3Content = $bab3Content ?? ($config['bab3'] ?? '');
            $hasPieChart = str_contains($bab3Content, '[PIE_CHART_DOSEN]');
            $dosenLabels = [];
            $dosenData = [];
            
            $isUniv = empty(request('prodi_id'));

            if ($hasPieChart) {
                $pieStats = [];
                
                if ($isUniv) {
                    foreach($jadwals as $j) {
                        $name = $j->prodi->name ?? 'Unknown';
                        if (!isset($pieStats[$name])) {
                            $pieStats[$name] = 0;
                        }
                        $pieStats[$name] += $j->evaluations->count();
                    }
                } else {
                    foreach($jadwals as $j) {
                        $name = $j->dosen->name ?? 'Unknown';
                        if (!isset($pieStats[$name])) {
                            $pieStats[$name] = 0;
                        }
                        $pieStats[$name] += $j->evaluations->count();
                    }
                }
                
                arsort($pieStats); // Urutkan dari responden terbanyak
                
                // Ambil top 10, sisanya gabung ke "Lainnya"
                if (count($pieStats) > 10) {
                    $top10 = array_slice($pieStats, 0, 10);
                    $others = array_slice($pieStats, 10);
                    $labelLainnya = $isUniv ? 'Prodi Lainnya (' . count($others) . ' Prodi)' : 'Dosen Lainnya (' . count($others) . ' Orang)';
                    $top10[$labelLainnya] = array_sum($others);
                    $pieStats = $top10;
                }

                $dosenLabels = array_keys($pieStats);
                $dosenData = array_values($pieStats);

                $chartTitle = $isUniv ? 'Proporsi Responden Berdasarkan Program Studi' : 'Proporsi Responden Berdasarkan Dosen';

                $pieChartHtml = '<div style="width: 100%; margin: 30px auto; border: 1px solid #ddd; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);"><h4 style="text-align: center; margin-bottom: 20px; font-size: 14pt;">' . $chartTitle . '</h4><div style="position: relative; height: 500px; width: 100%; display: flex; justify-content: center;"><canvas id="dosenPieChart"></canvas></div></div>';
                $bab3Content = str_replace('[PIE_CHART_DOSEN]', $pieChartHtml, $bab3Content);
            }
            $activeProdiName = $isUniv ? 'Universitas Sumatera Selatan' : ucwords(strtolower($prodis->firstWhere('id', request('prodi_id'))->name ?? 'Ilmu Komputer'));
            $activePeriodeName = request('periode') ? trim(str_ireplace('REGULER', '', request('periode'))) : 'saat ini';
            $activeTotalResponden = 0;
            $overallTotalScore = 0;
            $overallTotalQuestions = 0;
            
            foreach($jadwals as $j) { 
                $activeTotalResponden += $j->evaluations->count(); 
                foreach ($j->evaluations as $eval) {
                    $answers = is_string($eval->answers) ? json_decode($eval->answers, true) : $eval->answers;
                    if (is_array($answers)) {
                        $overallTotalScore += array_sum($answers);
                        $overallTotalQuestions += count($answers);
                    }
                }
            }
            $activeTotalDosen = $jadwals->unique('dosen_id')->count();

            $overallAvgScore = $overallTotalQuestions > 0 ? ($overallTotalScore / $overallTotalQuestions) : 0;
            $overallPredikat = 'Sangat Kurang';
            if ($overallAvgScore >= 4.5) $overallPredikat = 'Sangat Baik';
            elseif ($overallAvgScore >= 3.5) $overallPredikat = 'Baik';
            elseif ($overallAvgScore >= 2.5) $overallPredikat = 'Cukup';
            elseif ($overallAvgScore >= 1.5) $overallPredikat = 'Kurang';

            if ($isUniv) {
                $bab3Content = str_ireplace(['Program Studi [NAMA_PRODI]', 'Prodi [NAMA_PRODI]'], ['[NAMA_PRODI]', '[NAMA_PRODI]'], $bab3Content);
            }

            $bab3Content = str_replace(
                ['[NAMA_PRODI]', '[PERIODE]', '[TOTAL_RESPONDEN]', '[TOTAL_DOSEN]', '[RATA_RATA_PREDIKAT]', '[GRAFIK_INSTRUMEN]', '[TABEL_EVALUASI]'],
                [$activeProdiName, $activePeriodeName, $activeTotalResponden, $activeTotalDosen, $overallPredikat, '', ''],
                $bab3Content
            );
            $bab3Content = str_replace('<p></p>', '', $bab3Content);
        @endphp
        @if(!empty($bab3Content))
            <div class="content-text mb-4">{!! $bab3Content !!}</div>
        @endif

        <table class="book-table" style="font-size: 8pt;">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 3%; vertical-align: middle;">No</th>
                    <th rowspan="2" style="width: 18%; vertical-align: middle;">Nama Dosen</th>
                    <th rowspan="2" style="width: 18%; vertical-align: middle;">Mata Kuliah</th>
                    <th rowspan="2" style="width: 11%; vertical-align: middle;">Program Studi</th>
                    <th rowspan="2" style="width: 4%; vertical-align: middle;">Resp.</th>
                    <th colspan="3" style="text-align: center;">Aspek Penilaian dan Hasil Penilaian</th>
                    <th rowspan="2" style="width: 8%; vertical-align: middle;">Nilai</th>
                    <th rowspan="2" style="width: 11%; vertical-align: middle;">Kategori</th>
                </tr>
                <tr>
                    <th style="width: 9%; vertical-align: middle;">PBM</th>
                    <th style="width: 9%; vertical-align: middle;">KKD</th>
                    <th style="width: 9%; vertical-align: middle;">KSP</th>
                </tr>
            </thead>
            <tbody>
                @php $currentDosenId = null; @endphp
                @forelse($jadwals as $index => $jadwal)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        @if($currentDosenId !== $jadwal->dosen_id)
                            <td><b>{{ $jadwal->dosen->name ?? 'N/A' }}</b></td>
                            @php $currentDosenId = $jadwal->dosen_id; @endphp
                        @else
                            <td style="text-align: center; color: #888; font-size: 10pt;">"</td>
                        @endif
                        
                        @php 
                            $mkName = $jadwal->mataKuliah->name ?? 'N/A';
                            if(!empty($jadwal->mataKuliah->code) && $jadwal->mataKuliah->code !== 'N/A') {
                                $mkName .= ' (' . $jadwal->mataKuliah->code . ')';
                            }
                        @endphp
                        <td>{{ $mkName }}</td>
                        <td style="text-align: center;">{{ ucwords(strtolower($jadwal->prodi->name ?? 'N/A')) }}</td>
                        <td style="text-align: center;">{{ $jadwal->evaluations->count() }}</td>
                        <td style="text-align: center;">
                            <span style="font-size: 9pt;">{{ number_format($jadwal->avg_A, 1) }}</span>
                            <span class="text-muted" style="font-size: 6.5pt; display: block; margin-top: 1px;">({{ $jadwal->pred_A }})</span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 9pt;">{{ number_format($jadwal->avg_B, 1) }}</span>
                            <span class="text-muted" style="font-size: 6.5pt; display: block; margin-top: 1px;">({{ $jadwal->pred_B }})</span>
                        </td>
                        <td style="text-align: center;">
                            <span style="font-size: 9pt;">{{ number_format($jadwal->avg_C, 1) }}</span>
                            <span class="text-muted" style="font-size: 6.5pt; display: block; margin-top: 1px;">({{ $jadwal->pred_C }})</span>
                        </td>
                        <td style="text-align: center; font-weight: bold; font-size: 9pt;">{{ number_format($jadwal->average_score, 1) }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $jadwal->predikat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">Belum ada data evaluasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div style="margin-top: 15px; font-size: 10pt; line-height: 1.5;">
            <strong>Keterangan :</strong><br>
            PBM = Proses Belajar Mengajar<br>
            KKD = Kapabilitas Kompetensi Dosen<br>
            KSP = Ketersediaan Sarana Prasarana
        </div>

        @php
            $questionTallies = [];
            foreach($questions as $q) {
                $questionTallies[$q->id] = [1=>0, 2=>0, 3=>0, 4=>0, 5=>0];
            }

            foreach($jadwals as $j) {
                foreach($j->evaluations as $eval) {
                    $answers = is_string($eval->answers) ? json_decode($eval->answers, true) : $eval->answers;
                    if(is_array($answers)) {
                        foreach($answers as $qKey => $score) {
                            if ($score === null || $score === 'TB' || !is_numeric($score)) {
                                continue;
                            }
                            $qId = (int) str_replace('q_', '', $qKey);
                            $intScore = (int) $score;
                            if(isset($questionTallies[$qId][$intScore])) {
                                $questionTallies[$qId][$intScore]++;
                            }
                        }
                    }
                }
            }
            $groupedQuestions = $questions->groupBy('section');
        @endphp

    </div>

    <!-- BAB IV -->
    @if(!empty($config['bab4']))
    @php
        $bab4Content = $config['bab4'];
        $sumAvgA = 0; $sumAvgB = 0; $sumAvgC = 0;
        $countJadwal = $jadwals->count();

        foreach($jadwals as $j) {
            $sumAvgA += $j->avg_A;
            $sumAvgB += $j->avg_B;
            $sumAvgC += $j->avg_C;
        }

        $overallAvgA = $countJadwal > 0 ? round($sumAvgA / $countJadwal, 1) : 0;
        $overallAvgB = $countJadwal > 0 ? round($sumAvgB / $countJadwal, 1) : 0;
        $overallAvgC = $countJadwal > 0 ? round($sumAvgC / $countJadwal, 1) : 0;

        $getPred = function($score) {
            if ($score >= 4.5) return 'Sangat Baik';
            if ($score >= 3.5) return 'Baik';
            if ($score >= 2.5) return 'Cukup';
            if ($score >= 1.5) return 'Kurang';
            return 'Sangat Kurang';
        };

        if (empty(request('prodi_id'))) {
            $bab4Content = str_ireplace(['Program Studi [NAMA_PRODI]', 'Prodi [NAMA_PRODI]'], ['[NAMA_PRODI]', '[NAMA_PRODI]'], $bab4Content);
        }

        $bab4Content = str_replace(
            ['[NAMA_PRODI]', '[PERIODE]', '[RATA_RATA_PREDIKAT]', '[SKOR_PBM]', '[PREDIKAT_PBM]', '[SKOR_KKD]', '[PREDIKAT_KKD]', '[SKOR_KSP]', '[PREDIKAT_KSP]'],
            [$activeProdiName, $activePeriodeName, $overallPredikat, number_format($overallAvgA, 1), $getPred($overallAvgA), number_format($overallAvgB, 1), $getPred($overallAvgB), number_format($overallAvgC, 1), $getPred($overallAvgC)],
            $bab4Content
        );

        // Generate dynamic analysis per instrument if placeholder exists
        if (str_contains($bab4Content, '[ANALISIS_PER_INSTRUMEN]')) {
            $analisisInstrumenHtml = '<div style="margin-top: 15px;">';
            foreach($groupedQuestions as $sectionName => $qs) {
                $analisisInstrumenHtml .= "<p style='margin-bottom:10px; font-weight: bold;'>Analisis Aspek {$sectionName}:</p><ul style='margin-bottom: 20px;'>";
                foreach($qs as $q) {
                    $tally = $questionTallies[$q->id] ?? [1=>0, 2=>0, 3=>0, 4=>0, 5=>0];
                    $total = array_sum($tally);
                    if ($total > 0) {
                        $pct5 = round(($tally[5] / $total) * 100, 1);
                        $pct4 = round(($tally[4] / $total) * 100, 1);
                        $pct3 = round(($tally[3] / $total) * 100, 1);
                        $pct12 = round((($tally[1] + $tally[2]) / $total) * 100, 1);
                        
                        if ($pct5 >= 50) {
                            $desc = "Sangat membanggakan, mayoritas mutlak responden (<strong>{$pct5}%</strong>) memberikan penilaian <strong>Sangat Baik</strong>, didukung oleh penilaian Baik sebesar {$pct4}%. Hal ini menegaskan bahwa kualitas pada indikator ini telah melampaui ekspektasi mahasiswa.";
                        } elseif ($pct4 + $pct5 >= 60) {
                            $desc = "Sebagian besar responden memberikan respons positif, dengan akumulasi <strong>" . ($pct4+$pct5) . "%</strong> menilai Baik hingga Sangat Baik. Indikator ini berjalan dengan optimal dan patut dipertahankan.";
                        } elseif ($pct3 >= 40) {
                            $desc = "Penilaian cenderung berada pada tingkat rata-rata, dengan <strong>{$pct3}%</strong> responden merasa Cukup. Diperlukan peninjauan lebih lanjut untuk meningkatkan kualitas indikator ini agar mencapai standar yang lebih memuaskan.";
                        } elseif ($pct12 >= 30) {
                            $desc = "Terdapat porsi yang signifikan (<strong>{$pct12}%</strong>) dari responden yang memberikan penilaian Kurang hingga Sangat Kurang. Ini menjadi area evaluasi kritis yang membutuhkan intervensi dan perbaikan segera.";
                        } else {
                            $desc = "Distribusi penilaian cukup bervariasi dengan kecenderungan positif moderat (Sangat Baik: {$pct5}%, Baik: {$pct4}%, Cukup: {$pct3}%).";
                        }
                        
                        $analisisInstrumenHtml .= "<li style='margin-bottom:10px; text-align: justify; line-height: 1.6;'>Terkait indikator <em>\"{$q->question_text}\"</em>: {$desc}</li>";
                    }
                }
                $analisisInstrumenHtml .= "</ul>";
            }
            $analisisInstrumenHtml .= "</div>";
            $bab4Content = str_replace('[ANALISIS_PER_INSTRUMEN]', $analisisInstrumenHtml, $bab4Content);
        }
    @endphp
    <div class="page">
        <div class="chapter-title">BAB IV<br>ANALISIS DAN PEMBAHASAN</div>
        <div class="content-text">{!! $bab4Content !!}</div>
    </div>
    @endif

    <!-- BAB V -->
    @if(!empty($config['bab5']))
    @php
        $bab5Content = $config['bab5'];
        if (empty(request('prodi_id'))) {
            $bab5Content = str_ireplace(['Program Studi [NAMA_PRODI]', 'Prodi [NAMA_PRODI]'], ['[NAMA_PRODI]', '[NAMA_PRODI]'], $bab5Content);
            $bab5Content = str_ireplace('Bagi Program Studi:', 'Bagi Fakultas/Universitas:', $bab5Content);
        }

        $bab5Content = str_replace(
            ['[NAMA_PRODI]', '[PERIODE]', '[RATA_RATA_PREDIKAT]', '[TOTAL_RESPONDEN]', '[TOTAL_DOSEN]', '[SKOR_PBM]', '[PREDIKAT_PBM]', '[SKOR_KKD]', '[PREDIKAT_KKD]', '[SKOR_KSP]', '[PREDIKAT_KSP]'],
            [$activeProdiName, $activePeriodeName, $overallPredikat, $activeTotalResponden, $activeTotalDosen, number_format($overallAvgA, 1), $getPred($overallAvgA), number_format($overallAvgB, 1), $getPred($overallAvgB), number_format($overallAvgC, 1), $getPred($overallAvgC)],
            $bab5Content
        );
    @endphp
    <div class="page">
        <div class="chapter-title">BAB V<br>KESIMPULAN DAN REKOMENDASI</div>
        <div class="content-text">{!! $bab5Content !!}</div>
    </div>
    @endif

    <!-- LAMPIRAN 1: INSTRUMEN -->
    <div class="page">
        <div class="chapter-title">LAMPIRAN 1<br>INSTRUMEN KUESIONER</div>
        <table class="book-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Bagian</th>
                    <th style="width: 70%;">Pertanyaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $index => $q)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $q->section }}</td>
                    <td>{{ $q->question_text }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- LAMPIRAN 2: GRAFIK -->
    <div class="page">
        <div class="chapter-title">LAMPIRAN 2<br>GRAFIK HASIL SURVEI INSTRUMEN</div>
        
        @foreach($groupedQuestions as $sectionName => $qs)
            <div style="margin-top: 20px; margin-bottom: 40px; border: 1px solid #ccc; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h4 style="background-color: #673ab7; color: white; padding: 10px 15px; border-radius: 5px; font-size: 12pt; margin-top: 0;">{{ $sectionName }}</h4>
                
                @foreach($qs as $q)
                    <div style="margin-top: 20px; margin-bottom: 30px; page-break-inside: avoid;">
                        <p style="font-size: 11pt; margin-bottom: 5px;">{{ $q->order_num }}. {{ $q->question_text }}</p>
                        <p style="font-size: 9pt; color: #666; margin-bottom: 10px;">{{ $activeTotalResponden }} jawaban</p>
                        
                        <div style="display: flex; justify-content: center; width: 100%;">
                            <div style="position: relative; height: 250px; width: 80%;">
                                <canvas id="barChart_{{ $q->id }}"></canvas>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <!-- LAMPIRAN 3: SURAT TUGAS -->
    @if(!empty($config['surat_tugas']))
    <div class="page single-page-content">
        <div class="chapter-title">LAMPIRAN 3<br>SURAT TUGAS / KEPUTUSAN</div>
        <div style="text-align: center; margin-top: 2rem;">
            <img src="{{ asset($config['surat_tugas']) }}" style="max-width: 100%; max-height: 22cm; object-fit: contain;">
        </div>
    </div>
    @endif

    <!-- LAMPIRAN 4: DOKUMENTASI -->
    @if(!empty($config['dokumentasi']))
    <div class="page single-page-content">
        <div class="chapter-title">LAMPIRAN 4<br>DOKUMENTASI PELAKSANAAN</div>
        <div style="text-align: center; margin-top: 2rem;">
            <img src="{{ asset($config['dokumentasi']) }}" style="max-width: 100%; max-height: 22cm; object-fit: contain;">
        </div>
    </div>
    @endif

    <!-- LAMPIRAN TAMBAHAN -->
    @if(!empty($config['lampiran']))
    <div class="page">
        <div class="chapter-title">LAMPIRAN TAMBAHAN</div>
        <div class="content-text">{!! $config['lampiran'] !!}</div>
    </div>
    @endif

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var predikatElem = document.getElementById('predikatChart');
        if (predikatElem) {
            var ctx = predikatElem.getContext('2d');
            var chartData = @json(array_values($chartData));
            var chartLabels = @json(array_keys($chartData));
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Jumlah Dosen per Predikat',
                        data: chartData,
                        backgroundColor: [
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(255, 159, 64, 0.6)',
                            'rgba(255, 99, 132, 0.6)'
                        ],
                        borderColor: [
                            'rgba(75, 192, 192, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom'
                        }
                    }
                }
            });
        }

    });

    // Auto Generate TOC - Harus tunggu semua gambar/font selesai di-load
    window.addEventListener('load', function() {
        var autoToc = document.getElementById('auto-toc');
        if (autoToc) {
            function toRoman(num) {
                var lookup = {m:1000,cm:900,d:500,cd:400,c:100,xc:90,l:50,xl:40,x:10,ix:9,v:5,iv:4,i:1};
                var roman = '', i;
                for (i in lookup) {
                    while (num >= lookup[i]) {
                        roman += i;
                        num -= lookup[i];
                    }
                }
                return roman;
            }

            var tocHtml = '<div style="margin-top: 1rem;">';
            var dummy = document.createElement('div');
            dummy.style.height = '29.7cm'; // Ukuran A4
            document.body.appendChild(dummy);
            var a4Height = dummy.offsetHeight;
            document.body.removeChild(dummy);

            var pages = document.querySelectorAll('.page');
            var preambleNum = 1;
            var pageNum = 1;
            var isRoman = true;

            pages.forEach(function(page) {
                var titleEl = page.querySelector('.chapter-title');
                var printedPages = Math.ceil(page.offsetHeight / a4Height);
                if (printedPages < 1) printedPages = 1;

                if (titleEl) {
                    var titleText = titleEl.innerHTML.replace(/<br\s*[\/]?>/gi, ' - ');
                    var temp = document.createElement('div');
                    temp.innerHTML = titleText;
                    titleText = temp.textContent || temp.innerText || "";
                    
                    if (titleText.toUpperCase().includes('BAB I -')) {
                        isRoman = false;
                        pageNum = 1;
                    }

                    if (titleText.trim() !== '' && !titleText.toUpperCase().includes('DAFTAR ISI')) {
                        var displayNum = isRoman ? toRoman(preambleNum) : pageNum;
                        tocHtml += '<div style="display: flex; justify-content: space-between; margin-bottom: 10px;">' +
                                   '<span style="font-weight: bold;">' + titleText + '</span>' +
                                   '<span style="flex-grow: 1; border-bottom: 2px dotted #ccc; margin: 0 10px; position: relative; top: -6px;"></span>' +
                                   '<span>' + displayNum + '</span>' +
                                   '</div>';
                    }
                }

                if (isRoman) {
                    preambleNum += printedPages;
                } else {
                    pageNum += printedPages;
                }
            });

            tocHtml += '</div>';
            autoToc.innerHTML = tocHtml;
        }

        // Render Pie Chart if element exists
        var ctxDosen = document.getElementById('dosenPieChart');
        if (ctxDosen) {
            var dosenLabels = {!! json_encode($dosenLabels ?? []) !!};
            var dosenData = {!! json_encode($dosenData ?? []) !!};
            
            new Chart(ctxDosen, {
                type: 'pie',
                plugins: [ChartDataLabels],
                data: {
                    labels: dosenLabels,
                    datasets: [{
                        data: dosenData,
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', 
                            '#858796', '#5a5c69', '#2e59d9', '#17a673', '#2c9faf',
                            '#d1d3e2' // Warna tambahan untuk 'Dosen Lainnya'
                        ],
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 10
                    },
                    plugins: {
                        datalabels: {
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11
                            },
                            display: function(context) {
                                let data = context.dataset.data;
                                let value = data[context.dataIndex];
                                let sum = data.reduce((a, b) => a + b, 0);
                                let percentage = (value * 100 / sum);
                                return percentage >= 4; // Hide label if < 4% to prevent overlap
                            },
                            formatter: (value, ctx) => {
                                let sum = 0;
                                let dataArr = ctx.chart.data.datasets[0].data;
                                dataArr.map(data => {
                                    sum += data;
                                });
                                let percentage = (value * 100 / sum).toFixed(1) + "%";
                                return percentage;
                            }
                        },
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                },
                                padding: 15,
                                boxWidth: 15
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        label += context.parsed + ' responden';
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Render Bar Charts for Instruments
        var questionTallies = {!! json_encode($questionTallies ?? []) !!};
        var maxScale = {{ $maxScale ?? 4 }};
        var barLabels = maxScale === 5
            ? [['1', 'Sangat Kurang'], '2', '3', '4', ['5', 'Sangat Baik']]
            : [['1', 'Sangat Kurang'], '2', '3', ['4', 'Sangat Baik']];

        Object.keys(questionTallies).forEach(function(qId) {
            var ctxBar = document.getElementById('barChart_' + qId);
            if (ctxBar) {
                var tallies = questionTallies[qId];
                var dataArr = maxScale === 5
                    ? [tallies[1]||0, tallies[2]||0, tallies[3]||0, tallies[4]||0, tallies[5]||0]
                    : [tallies[1]||0, tallies[2]||0, tallies[3]||0, tallies[4]||0];
                new Chart(ctxBar, {
                    type: 'bar',
                    plugins: [ChartDataLabels],
                    data: {
                        labels: barLabels,
                        datasets: [{
                            data: dataArr,
                            backgroundColor: '#673ab7',
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: { top: 30 }
                        },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                color: '#333',
                                anchor: 'end',
                                align: 'top',
                                offset: 4,
                                formatter: (value, ctx) => {
                                    if (value === 0) return '';
                                    let sum = 0;
                                    let dArr = ctx.chart.data.datasets[0].data;
                                    dArr.map(data => { sum += data; });
                                    let pct = sum > 0 ? (value * 100 / sum).toFixed(1) : 0;
                                    return value + ' (' + pct + '%)';
                                },
                                font: { size: 10, weight: 'bold' },
                                textAlign: 'center'
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                suggestedMax: Math.max(...dataArr) > 0 ? Math.max(...dataArr) * 1.2 : 10,
                                ticks: { stepSize: 20 }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    });
</script>

</body>
</html>
