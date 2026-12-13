<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $survey->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
        }
        select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }
    </style>
</head>
<body class="py-10 px-4 min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 text-gray-800 relative overflow-x-hidden">
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('survey.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                &larr; Kembali ke Portal Kuesioner
            </a>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">{{ $survey->frequency }}</span>
        </div>

        <div class="text-center mb-8">
            <img src="{{ asset('uss-logo.png') }}" alt="Logo Universitas Sumatera Selatan" class="h-20 mx-auto mb-3 object-contain drop-shadow-md" onerror="this.style.display='none'">
            <h2 class="text-lg md:text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-700 to-indigo-800 tracking-widest uppercase">Universitas Sumatera Selatan</h2>
        </div>

        <!-- Header -->
        <div class="glass-card rounded-2xl mb-8 p-8 md:p-10 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-teal-500 via-indigo-500 to-purple-500"></div>
            <h1 class="text-2xl md:text-3xl font-extrabold mb-3 tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-teal-700 to-indigo-700">
                {{ $survey->title }}
            </h1>
            <p class="text-gray-600 leading-relaxed mb-5">{{ $survey->description }}</p>

            <div class="bg-indigo-50/50 rounded-xl p-5 border border-indigo-100/50">
                <p class="font-medium text-indigo-900 mb-3">Panduan Penilaian (Sama dengan Skala EDOM):</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-y-2 gap-x-4 text-sm font-medium">
                    <div class="flex items-center space-x-2"><span class="w-6 h-6 rounded bg-indigo-600 text-white flex items-center justify-center">5</span><span>Sangat Baik (SB)</span></div>
                    <div class="flex items-center space-x-2"><span class="w-6 h-6 rounded bg-indigo-500 text-white flex items-center justify-center">4</span><span>Baik (B)</span></div>
                    <div class="flex items-center space-x-2"><span class="w-6 h-6 rounded bg-indigo-400 text-white flex items-center justify-center">3</span><span>Cukup (C)</span></div>
                    <div class="flex items-center space-x-2"><span class="w-6 h-6 rounded bg-indigo-300 text-white flex items-center justify-center">2</span><span>Kurang Baik (KB)</span></div>
                    <div class="flex items-center space-x-2 md:col-span-2"><span class="w-6 h-6 rounded bg-indigo-200 text-indigo-800 flex items-center justify-center">1</span><span>Sangat Kurang Baik (SKB)</span></div>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                Mohon lengkapi seluruh kolom wajib dan pastikan semua pertanyaan telah dinilai.
            </div>
        @endif

        <form action="{{ route('survey.submit', $survey->slug) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Identitas Responden -->
            <div class="glass-card rounded-2xl p-8 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="periode" class="block text-sm font-semibold text-gray-800 mb-2">Periode / Tahun <span class="text-pink-500">*</span></label>
                        <input type="text" id="periode" name="periode" list="periode_list" value="{{ old('periode', $defaultPeriode) }}" class="w-full bg-white/70 border border-gray-200 text-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium" required>
                        <datalist id="periode_list">
                            @foreach($periodes as $p)
                                <option value="{{ $p }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label for="respondent_role" class="block text-sm font-semibold text-gray-800 mb-2">Peran / Status Responden</label>
                        <input type="text" id="respondent_role" name="respondent_role" value="{{ old('respondent_role', $survey->target_respondent) }}" class="w-full bg-white/70 border border-gray-200 text-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                    </div>
                </div>

                @if($survey->needs_prodi)
                <div>
                    <label for="prodi_id" class="block text-sm font-semibold text-gray-800 mb-2">{{ $survey->unit_label }} <span class="text-pink-500">*</span></label>
                    <select id="prodi_id" name="prodi_id" class="w-full bg-white/70 border border-gray-200 text-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium" required>
                        <option value="" disabled selected>-- Pilih {{ $survey->unit_label }} --</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>{{ $prodi->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label for="respondent_name" class="block text-sm font-semibold text-gray-800 mb-2">Nama / Instansi (Opsional / Boleh Anonim)</label>
                    <input type="text" id="respondent_name" name="respondent_name" value="{{ old('respondent_name') }}" placeholder="Boleh dikosongkan jika ingin anonim" class="w-full bg-white/70 border border-gray-200 text-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                </div>
            </div>

            <!-- Pertanyaan -->
            @php $questionNumber = 1; @endphp
            @foreach($groupedQuestions as $sectionName => $questions)
                <div class="pt-2">
                    @if($sectionName)
                    <div class="inline-block px-4 py-2 rounded-lg bg-indigo-100 text-indigo-800 font-bold tracking-wider text-sm mb-4 shadow-sm border border-indigo-200">
                        {{ $sectionName }}
                    </div>
                    @endif

                    <div class="space-y-5">
                        @foreach($questions as $q)
                        <div class="glass-card rounded-2xl p-6 sm:p-8 hover:shadow-xl transition-all duration-300 border-l-4 border-l-transparent hover:border-l-indigo-500">
                            <label class="block text-lg font-medium text-gray-800 mb-6 leading-relaxed">
                                <span class="font-bold text-indigo-600 mr-2">{{ $questionNumber++ }}.</span> {{ $q->question_text }} <span class="text-pink-500">*</span>
                            </label>

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between sm:justify-center w-full max-w-2xl mx-auto px-2">
                                <span class="text-sm font-semibold text-gray-400 uppercase tracking-widest hidden sm:block w-40 whitespace-nowrap text-right pr-6">Sangat Kurang</span>
                                <div class="flex justify-between sm:justify-center w-full sm:w-auto space-x-0 sm:space-x-6">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="relative flex flex-col items-center cursor-pointer group">
                                            <input type="radio" name="sq_{{ $q->id }}" value="{{ $i }}" class="peer sr-only" {{ old('sq_' . $q->id) == $i ? 'checked' : '' }} required>
                                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center border-2 border-gray-200 bg-white text-gray-500 text-lg font-bold transition-all duration-200 ease-in-out group-hover:border-indigo-300 group-hover:bg-indigo-50 peer-checked:bg-indigo-600 peer-checked:border-indigo-600 peer-checked:text-white peer-checked:shadow-lg peer-checked:shadow-indigo-500/40 scale-100 peer-checked:scale-110">
                                                {{ $i }}
                                            </div>
                                        </label>
                                    @endfor
                                </div>
                                <span class="text-sm font-semibold text-gray-400 uppercase tracking-widest hidden sm:block w-40 whitespace-nowrap text-left pl-6">Sangat Baik</span>
                            </div>

                            <div class="flex justify-between sm:hidden mt-4 px-1 text-xs font-semibold text-gray-400 uppercase tracking-widest">
                                <span>Sangat Kurang</span>
                                <span>Sangat Baik</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Saran -->
            <div class="glass-card rounded-2xl p-8">
                <label for="saran" class="block text-lg font-semibold text-gray-800 mb-3">Saran / Masukan / Rekomendasi (Opsional)</label>
                <textarea id="saran" name="saran" rows="4" class="w-full bg-white/70 border border-gray-200 text-gray-700 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium resize-y" placeholder="Tuliskan saran atau masukan konstruktif di sini...">{{ old('saran') }}</textarea>
            </div>

            <!-- Submit -->
            <div class="glass-card rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold text-lg py-4 px-10 rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-[1.02]">
                    Kirim Penilaian
                </button>
                <button type="reset" class="w-full sm:w-auto text-gray-500 font-semibold hover:text-gray-800 px-4 py-2 transition-colors">
                    Kosongkan formulir
                </button>
            </div>
        </form>
    </div>
</body>
</html>
