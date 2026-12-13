@php
    $kompetensiList = [
        'etika' => 'Etika & Integritas',
        'keahlian_bidang' => 'Keahlian Berdasarkan Bidang Ilmu',
        'bahasa_inggris' => 'Bahasa Inggris',
        'penggunaan_ti' => 'Penggunaan Teknologi Informasi',
        'komunikasi' => 'Komunikasi',
        'kerja_sama' => 'Kerja Sama Tim',
        'pengembangan_diri' => 'Pengembangan Diri',
        'kewirausahaan' => 'Kewirausahaan',
    ];
@endphp

<!-- A. Data Pokok Lulusan (IS-04) -->
<div class="glass-card rounded-2xl p-8 space-y-5">
    <h3 class="text-lg font-bold text-indigo-900 border-b border-indigo-100 pb-2">A. Data Pokok Lulusan</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="nim" class="block text-sm font-semibold text-gray-800 mb-1">NIM <span class="text-pink-500">*</span></label>
            <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="nama" class="block text-sm font-semibold text-gray-800 mb-1">Nama Lengkap <span class="text-pink-500">*</span></label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="tahun_masuk" class="block text-sm font-semibold text-gray-800 mb-1">Tahun Masuk <span class="text-pink-500">*</span></label>
            <input type="number" id="tahun_masuk" name="tahun_masuk" min="1990" max="2035" value="{{ old('tahun_masuk') }}" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="tahun_lulus" class="block text-sm font-semibold text-gray-800 mb-1">Tahun Lulus <span class="text-pink-500">*</span></label>
            <input type="number" id="tahun_lulus" name="tahun_lulus" min="1995" max="2035" value="{{ old('tahun_lulus', date('Y')) }}" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="md:col-span-2">
            <label for="kontak" class="block text-sm font-semibold text-gray-800 mb-1">Kontak (No. HP / WhatsApp / Email) <span class="text-pink-500">*</span></label>
            <input type="text" id="kontak" name="kontak" value="{{ old('kontak') }}" placeholder="08xx... / email@domain.com" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
    </div>
</div>

<!-- B. Status & Masa Tunggu -->
<div class="glass-card rounded-2xl p-8 space-y-5">
    <h3 class="text-lg font-bold text-indigo-900 border-b border-indigo-100 pb-2">B. Status Saat Ini &amp; Transisi Kerja</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label for="status_kerja" class="block text-sm font-semibold text-gray-800 mb-1">Status Saat Ini <span class="text-pink-500">*</span></label>
            <select id="status_kerja" name="status_kerja" required class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                <option value="" disabled {{ old('status_kerja') ? '' : 'selected' }}>-- Pilih Status --</option>
                <option value="bekerja" {{ old('status_kerja') === 'bekerja' ? 'selected' : '' }}>Bekerja (Full Time / Part Time)</option>
                <option value="wirausaha" {{ old('status_kerja') === 'wirausaha' ? 'selected' : '' }}>Wirausaha / Wiraswasta</option>
                <option value="studi_lanjut" {{ old('status_kerja') === 'studi_lanjut' ? 'selected' : '' }}>Melanjutkan Pendidikan (Studi Lanjut)</option>
                <option value="mencari_kerja" {{ old('status_kerja') === 'mencari_kerja' ? 'selected' : '' }}>Tidak Bekerja tetapi Sedang Mencari Kerja</option>
                <option value="belum_memungkinkan" {{ old('status_kerja') === 'belum_memungkinkan' ? 'selected' : '' }}>Belum Memungkinkan Bekerja</option>
            </select>
        </div>
        <div>
            <label for="bulan_mulai_cari_kerja" class="block text-sm font-semibold text-gray-800 mb-1">Bulan Mulai Mencari Kerja (Relatif Lulus)</label>
            <input type="number" id="bulan_mulai_cari_kerja" name="bulan_mulai_cari_kerja" min="0" max="60" value="{{ old('bulan_mulai_cari_kerja') }}" placeholder="Misal: 1 (bulan)" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="jumlah_lamaran" class="block text-sm font-semibold text-gray-800 mb-1">Jumlah Lamaran yang Dikirim</label>
            <input type="number" id="jumlah_lamaran" name="jumlah_lamaran" min="0" max="999" value="{{ old('jumlah_lamaran') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="md:col-span-2">
            <label for="waktu_tunggu_bulan" class="block text-sm font-semibold text-gray-800 mb-1">Waktu Tunggu Mendapatkan Pekerjaan Pertama (Bulan)</label>
            <input type="number" step="0.5" min="0" max="60" id="waktu_tunggu_bulan" name="waktu_tunggu_bulan" value="{{ old('waktu_tunggu_bulan') }}" placeholder="Isi 0 jika sudah bekerja sebelum lulus" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
    </div>
</div>

<!-- C. Data Pekerjaan (Jika Bekerja) -->
<div id="tracer_section_bekerja" class="glass-card rounded-2xl p-8 space-y-5 {{ old('status_kerja') === 'bekerja' ? '' : 'hidden' }}">
    <h3 class="text-lg font-bold text-indigo-900 border-b border-indigo-100 pb-2">C. Data Pekerjaan</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Nama Perusahaan / Instansi</label>
            <input type="text" name="nama_tempat_kerja" value="{{ old('nama_tempat_kerja') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Jabatan / Posisi</label>
            <input type="text" name="jabatan" value="{{ old('jabatan') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Jenis Instansi</label>
            <select name="jenis_instansi" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Jenis Instansi --</option>
                @foreach(['Instansi Pemerintah', 'BUMN / BUMD', 'Perusahaan Swasta', 'Organisasi Non-Profit / LSM', 'Institusi Pendidikan', 'Lainnya'] as $ji)
                    <option value="{{ $ji }}" {{ old('jenis_instansi') === $ji ? 'selected' : '' }}>{{ $ji }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Tingkat Tempat Kerja</label>
            <select name="tingkat_tempat_kerja" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Tingkat --</option>
                <option value="lokal" {{ old('tingkat_tempat_kerja') === 'lokal' ? 'selected' : '' }}>Lokal / Wilayah</option>
                <option value="nasional" {{ old('tingkat_tempat_kerja') === 'nasional' ? 'selected' : '' }}>Nasional</option>
                <option value="multinasional" {{ old('tingkat_tempat_kerja') === 'multinasional' ? 'selected' : '' }}>Multinasional / Internasional</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Keeratan Bidang Studi dengan Pekerjaan</label>
            <select name="keeratan_bidang" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Keeratan --</option>
                <option value="sangat_erat" {{ old('keeratan_bidang') === 'sangat_erat' ? 'selected' : '' }}>Sangat Erat</option>
                <option value="erat" {{ old('keeratan_bidang') === 'erat' ? 'selected' : '' }}>Erat</option>
                <option value="cukup_erat" {{ old('keeratan_bidang') === 'cukup_erat' ? 'selected' : '' }}>Cukup Erat</option>
                <option value="kurang_erat" {{ old('keeratan_bidang') === 'kurang_erat' ? 'selected' : '' }}>Kurang Erat</option>
                <option value="tidak_erat" {{ old('keeratan_bidang') === 'tidak_erat' ? 'selected' : '' }}>Tidak Sama Sekali</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Tingkat Pendidikan yang Sesuai</label>
            <select name="tingkat_pendidikan_sesuai" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Kesesuaian --</option>
                <option value="setingkat_lebih_tinggi" {{ old('tingkat_pendidikan_sesuai') === 'setingkat_lebih_tinggi' ? 'selected' : '' }}>Setingkat Lebih Tinggi</option>
                <option value="sama" {{ old('tingkat_pendidikan_sesuai') === 'sama' ? 'selected' : '' }}>Tingkat yang Sama</option>
                <option value="lebih_rendah" {{ old('tingkat_pendidikan_sesuai') === 'lebih_rendah' ? 'selected' : '' }}>Setingkat Lebih Rendah</option>
                <option value="tidak_perlu_pt" {{ old('tingkat_pendidikan_sesuai') === 'tidak_perlu_pt' ? 'selected' : '' }}>Tidak Perlu Pendidikan Tinggi</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Sertifikat Kompetensi / Profesi</label>
            <input type="text" name="sertifikat_kompetensi" value="{{ old('sertifikat_kompetensi') }}" placeholder="Nama sertifikat (jika ada)" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Rentang Pendapatan per Bulan</label>
            <select name="rentang_pendapatan" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Rentang --</option>
                @foreach(['< Rp 3 Juta', 'Rp 3 - 5 Juta', 'Rp 5 - 10 Juta', '> Rp 10 Juta'] as $rp)
                    <option value="{{ $rp }}" {{ old('rentang_pendapatan') === $rp ? 'selected' : '' }}>{{ $rp }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- D. Data Usaha (Jika Wirausaha) -->
<div id="tracer_section_wirausaha" class="glass-card rounded-2xl p-8 space-y-5 {{ old('status_kerja') === 'wirausaha' ? '' : 'hidden' }}">
    <h3 class="text-lg font-bold text-indigo-900 border-b border-indigo-100 pb-2">D. Data Wirausaha</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Nama Usaha</label>
            <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Bidang Usaha</label>
            <input type="text" name="bidang_usaha" value="{{ old('bidang_usaha') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Tahun Mulai Usaha</label>
            <input type="number" name="tahun_mulai_usaha" min="1995" max="2035" value="{{ old('tahun_mulai_usaha') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Jumlah Karyawan</label>
            <input type="number" name="jumlah_karyawan" min="0" value="{{ old('jumlah_karyawan') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
    </div>
</div>

<!-- E. Data Studi Lanjut (Jika Studi Lanjut) -->
<div id="tracer_section_studi" class="glass-card rounded-2xl p-8 space-y-5 {{ old('status_kerja') === 'studi_lanjut' ? '' : 'hidden' }}">
    <h3 class="text-lg font-bold text-indigo-900 border-b border-indigo-100 pb-2">E. Data Studi Lanjut</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Nama Perguruan Tinggi</label>
            <input type="text" name="nama_pt_lanjut" value="{{ old('nama_pt_lanjut') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Program Studi</label>
            <input type="text" name="prodi_lanjut" value="{{ old('prodi_lanjut') }}" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Jenjang</label>
            <select name="jenjang_lanjut" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Jenjang --</option>
                @foreach(['S2', 'S3', 'Profesi', 'Spesialis'] as $jl)
                    <option value="{{ $jl }}" {{ old('jenjang_lanjut') === $jl ? 'selected' : '' }}>{{ $jl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-800 mb-1">Sumber Biaya</label>
            <select name="sumber_biaya" class="w-full bg-white/70 border border-gray-200 rounded-xl px-4 py-3">
                <option value="">-- Pilih Sumber Biaya --</option>
                @foreach(['Biaya Sendiri', 'Beasiswa Pemerintah (LPDP/dll)', 'Beasiswa Instansi/Perusahaan', 'Lainnya'] as $sb)
                    <option value="{{ $sb }}" {{ old('sumber_biaya') === $sb ? 'selected' : '' }}>{{ $sb }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<!-- Tabel Kompetensi Kemdiktisaintek (Skala 1-5) -->
<div class="glass-card rounded-2xl p-8 space-y-4">
    <div>
        <h3 class="text-lg font-bold text-indigo-900">Kompetensi Lulusan (Format Inti Kemdiktisaintek, Skala 1–5)</h3>
        <p class="text-xs text-gray-500 mt-1">1 = Sangat Rendah, 5 = Sangat Tinggi. Bandingkan kompetensi yang Anda kuasai saat lulus dengan kebutuhan dunia kerja.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-indigo-100 text-indigo-900">
                    <th class="py-2 pr-3">Aspek Kompetensi</th>
                    <th class="py-2 px-3">Dikuasai (1–5) <span class="text-pink-500">*</span></th>
                    <th class="py-2 pl-3">Dibutuhkan Dunia Kerja (1–5) <span class="text-pink-500">*</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($kompetensiList as $kKey => $kLabel)
                <tr>
                    <td class="py-3 pr-3 font-medium text-gray-800">{{ $kLabel }}</td>
                    <td class="py-3 px-3">
                        <select name="kompetensi[{{ $kKey }}][dikuasai]" required class="w-full bg-white/80 border border-gray-200 rounded-lg px-3 py-2">
                            @for($s = 1; $s <= 5; $s++)
                                <option value="{{ $s }}" {{ old("kompetensi.$kKey.dikuasai") == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endfor
                        </select>
                    </td>
                    <td class="py-3 pl-3">
                        <select name="kompetensi[{{ $kKey }}][dibutuhkan]" required class="w-full bg-white/80 border border-gray-200 rounded-lg px-3 py-2">
                            @for($s = 1; $s <= 5; $s++)
                                <option value="{{ $s }}" {{ old("kompetensi.$kKey.dibutuhkan") == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endfor
                        </select>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status_kerja');
    const secBekerja = document.getElementById('tracer_section_bekerja');
    const secWirausaha = document.getElementById('tracer_section_wirausaha');
    const secStudi = document.getElementById('tracer_section_studi');

    function toggleTracerSections() {
        const val = statusSelect ? statusSelect.value : '';
        if (secBekerja) secBekerja.classList.toggle('hidden', val !== 'bekerja');
        if (secWirausaha) secWirausaha.classList.toggle('hidden', val !== 'wirausaha');
        if (secStudi) secStudi.classList.toggle('hidden', val !== 'studi_lanjut');
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', toggleTracerSections);
        toggleTracerSections();
    }
});
</script>
