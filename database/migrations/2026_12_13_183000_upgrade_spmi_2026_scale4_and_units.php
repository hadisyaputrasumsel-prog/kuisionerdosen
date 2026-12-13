<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prodis', function (Blueprint $table) {
            $table->string('amira_unit_id', 64)->nullable()->after('id');
            $table->string('unit_type', 40)->default('prodi')->after('name');
        });

        Schema::table('surveys', function (Blueprint $table) {
            $table->string('kode_instrumen', 30)->nullable()->unique()->after('id');
            $table->unsignedTinyInteger('skala_maks')->default(4)->after('order_num');
        });

        Schema::table('survey_questions', function (Blueprint $table) {
            $table->string('condition_key', 60)->nullable()->after('section');
            $table->string('condition_value', 100)->nullable()->after('condition_key');
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->unsignedTinyInteger('skala_maks')->default(4)->after('nim_hash');
        });

        Schema::table('survey_responses', function (Blueprint $table) {
            $table->unsignedTinyInteger('skala_maks')->default(4)->after('respondent_role');
        });

        // Tandai data jawaban lama agar tetap terbaca sebagai skala 1-5 dan tidak ditimpa
        DB::table('evaluations')->update(['skala_maks' => 5]);
        DB::table('survey_responses')->update(['skala_maks' => 5]);

        $this->mapExistingSurveysAndSeedNew();
        $this->seedAmiraUnits();
    }

    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn('skala_maks');
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn('skala_maks');
        });

        Schema::table('survey_questions', function (Blueprint $table) {
            $table->dropColumn(['condition_key', 'condition_value']);
        });

        Schema::table('surveys', function (Blueprint $table) {
            $table->dropUnique(['kode_instrumen']);
            $table->dropColumn(['kode_instrumen', 'skala_maks']);
        });

        Schema::table('prodis', function (Blueprint $table) {
            $table->dropColumn(['amira_unit_id', 'unit_type']);
        });
    }

    private function mapExistingSurveysAndSeedNew(): void
    {
        $now = now();

        $codeMap = [
            'kepuasan-layanan-akademik-sarpras' => 'IS-USS-26-02',
            'kepuasan-pengguna-lulusan' => 'IS-USS-26-03',
            'tracer-study-alumni' => 'IS-USS-26-04',
            'kepuasan-mitra-kerjasama' => 'IS-USS-26-05',
            'kepuasan-dosen-tendik' => 'IS-USS-26-06',
            'evaluasi-bimbingan-pa-skripsi' => 'IS-USS-26-07',
            'kepuasan-layanan-lab-perpus-it' => 'IS-USS-26-08',
            'kepuasan-layanan-kemahasiswaan-karier' => 'IS-USS-26-09',
            'kepuasan-layanan-tata-pamong-biro' => 'IS-USS-26-10',
            'kepuasan-layanan-lppm' => 'IS-USS-26-11',
            'pemahaman-vmts' => 'IS-USS-26-12',
            'evaluasi-program-mbkm-magang' => 'IS-USS-26-13',
            'peninjauan-kurikulum-needs-assessment' => 'IS-USS-26-14',
        ];

        foreach ($codeMap as $slug => $kode) {
            DB::table('surveys')->where('slug', $slug)->update([
                'kode_instrumen' => $kode,
                'skala_maks' => 4,
                'updated_at' => $now,
            ]);
        }

        // Pembaruan nama IS-05 (Mitra + Penerima PkM) & IS-10 (LPMA)
        DB::table('surveys')->where('slug', 'kepuasan-mitra-kerjasama')->update([
            'title' => 'Kepuasan Mitra Kerja Sama dan Penerima Manfaat PkM',
            'target_respondent' => 'Mitra MoU/MoA/IA & Penerima Manfaat PkM',
            'updated_at' => $now,
        ]);

        DB::table('surveys')->where('slug', 'kepuasan-layanan-tata-pamong-biro')->update([
            'title' => 'Kepuasan Layanan Tata Pamong dan Unit Pendukung',
            'description' => 'Evaluasi efektivitas layanan unit pendukung (BAAK, Biro Keuangan, Biro SDM, BAUK, UPT TIK, Kantor Kerjasama, LPMA).',
            'updated_at' => $now,
        ]);

        // Aturan bersyarat IS-07 Bagian B (hanya untuk mahasiswa yang sedang menempuh Tugas Akhir)
        $is07Id = DB::table('surveys')->where('slug', 'evaluasi-bimbingan-pa-skripsi')->value('id');
        if ($is07Id) {
            DB::table('survey_questions')
                ->where('survey_id', $is07Id)
                ->where('section', 'like', 'B.%')
                ->update([
                    'condition_key' => 'sedang_ta',
                    'condition_value' => 'ya',
                ]);
        }

        // Tambah IS-15 (PPKPT) jika belum ada
        if (!DB::table('surveys')->where('kode_instrumen', 'IS-USS-26-15')->exists()) {
            $is15Id = DB::table('surveys')->insertGetId([
                'kode_instrumen' => 'IS-USS-26-15',
                'slug' => 'rasa-aman-pencegahan-kekerasan-ppkpt',
                'title' => 'Rasa Aman dan Pencegahan Kekerasan (PPKPT)',
                'description' => 'Survei anonim penuh untuk pemantauan dan evaluasi pencegahan serta penanganan kekerasan di lingkungan perguruan tinggi (Permendikbudristek 55/2024).',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Mahasiswa, Dosen & Tendik',
                'needs_prodi' => true,
                'unit_label' => 'Unit / Program Studi',
                'is_active' => true,
                'order_num' => 15,
                'skala_maks' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $q15 = [
                ['A. RASA AMAN LINGKUNGAN KAMPUS', 'Saya merasa aman secara fisik dan psikologis selama beraktivitas di lingkungan kampus.'],
                ['A. RASA AMAN LINGKUNGAN KAMPUS', 'Interaksi antara dosen, tenaga kependidikan, dan mahasiswa berlangsung saling menghormati dan bebas dari perundungan atau pelecehan.'],
                ['B. SOSIALISASI & PENCEGAHAN', 'Kampus secara aktif mensosialisasikan kebijakan pencegahan dan penanganan kekerasan (PPKPT).'],
                ['B. SOSIALISASI & PENCEGAHAN', 'Saya mengetahui kanal pelaporan dan keberadaan Satgas PPKPT apabila terjadi tindak kekerasan.'],
                ['C. KEPERCAYAAN & PENANGANAN', 'Saya percaya laporan terkait kekerasan akan ditangani secara adil, rahasia, dan melindungi pelapor.'],
                ['C. KEPERCAYAAN & PENANGANAN', 'Fasilitas kampus (penerangan, CCTV, ruang layanan) mendukung terciptanya lingkungan yang aman.'],
            ];

            foreach ($q15 as $idx => [$sec, $txt]) {
                DB::table('survey_questions')->insert([
                    'survey_id' => $is15Id,
                    'section' => $sec,
                    'question_text' => $txt,
                    'order_num' => $idx + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Tambah IS-16 (Kepuasan Layanan PMB) jika belum ada
        if (!DB::table('surveys')->where('kode_instrumen', 'IS-USS-26-16')->exists()) {
            $is16Id = DB::table('surveys')->insertGetId([
                'kode_instrumen' => 'IS-USS-26-16',
                'slug' => 'kepuasan-layanan-pmb',
                'title' => 'Kepuasan Layanan Penerimaan Mahasiswa Baru (PMB)',
                'description' => 'Evaluasi kepuasan calon/mahasiswa baru terhadap informasi, sistem pendaftaran, seleksi, dan layanan daftar ulang PMB.',
                'frequency' => 'Per Kegiatan',
                'target_respondent' => 'Mahasiswa Baru',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi Pilihan',
                'is_active' => true,
                'order_num' => 16,
                'skala_maks' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $q16 = [
                ['A. INFORMASI & PROMOSI', 'Informasi jalur masuk, jadwal, biaya kuliah, dan beasiswa PMB disampaikan secara jelas dan mudah diakses.'],
                ['A. INFORMASI & PROMOSI', 'Materi promosi dan informasi program studi sesuai dengan kondisi layanan yang diterima.'],
                ['B. SISTEM & PROSES SELEKSI', 'Portal/sistem pendaftaran online PMB mudah digunakan dan minim kendala teknis.'],
                ['B. SISTEM & PROSES SELEKSI', 'Proses seleksi, pengumuman hasil, dan penentuan UKT/biaya berjalan transparan dan tepat waktu.'],
                ['C. PELAYANAN PETUGAS & DAFTAR ULANG', 'Petugas/panitia PMB melayani pertanyaan dan kendala pendaftar dengan ramah serta responsif.'],
                ['C. PELAYANAN PETUGAS & DAFTAR ULANG', 'Proses daftar ulang, verifikasi berkas, dan pengenalan kehidupan kampus (PKKMB) berjalan tertib.'],
                ['C. PELAYANAN PETUGAS & DAFTAR ULANG', 'Secara keseluruhan, saya puas terhadap layanan Penerimaan Mahasiswa Baru Universitas Sumatera Selatan.'],
            ];

            foreach ($q16 as $idx => [$sec, $txt]) {
                DB::table('survey_questions')->insert([
                    'survey_id' => $is16Id,
                    'section' => $sec,
                    'question_text' => $txt,
                    'order_num' => $idx + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function seedAmiraUnits(): void
    {
        $now = now();
        $units = [
            ['AMIRA-U-01', 'UNIVERSITAS SUMATERA SELATAN', 'universitas'],
            ['AMIRA-F-01', 'FAKULTAS ILMU KOMPUTER', 'fakultas'],
            ['AMIRA-F-02', 'FAKULTAS EKONOMI', 'fakultas'],
            ['AMIRA-F-03', 'FAKULTAS PERTANIAN', 'fakultas'],
            ['AMIRA-F-04', 'FAKULTAS ILMU SOSIAL DAN ILMU POLITIK', 'fakultas'],
            ['AMIRA-P-01', 'ILMU KOMPUTER', 'prodi'],
            ['AMIRA-P-02', 'MANAJEMEN', 'prodi'],
            ['AMIRA-P-03', 'AKUNTANSI', 'prodi'],
            ['AMIRA-P-04', 'AGRIBISNIS', 'prodi'],
            ['AMIRA-P-05', 'ILMU KOMUNIKASI', 'prodi'],
            ['AMIRA-P-06', 'MAGISTER MANAJEMEN (S2)', 'prodi'],
            ['AMIRA-L-01', 'LPMA (LEMBAGA PENJAMINAN MUTU DAN AKREDITASI)', 'lembaga'],
            ['AMIRA-L-02', 'LPPM (LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT)', 'lembaga'],
            ['AMIRA-B-01', 'BAAK (BIRO ADMINISTRASI AKADEMIK DAN KEMAHASISWAAN)', 'biro'],
            ['AMIRA-B-02', 'BIRO KEUANGAN', 'biro'],
            ['AMIRA-B-03', 'BIRO SDM / KEPEGAWAIAN', 'biro'],
            ['AMIRA-B-04', 'BAUK (BIRO ADMINISTRASI UMUM DAN KEUANGAN)', 'biro'],
            ['AMIRA-T-01', 'UPT TIK', 'upt'],
            ['AMIRA-T-02', 'UPT PERPUSTAKAAN', 'upt'],
            ['AMIRA-T-03', 'UPT LABORATORIUM', 'upt'],
            ['AMIRA-N-01', 'KANTOR KERJASAMA DAN HUBUNGAN INTERNASIONAL', 'unit'],
            ['AMIRA-N-02', 'PUSAT KARIER DAN KEWIRAUSAHAAN', 'unit'],
            ['AMIRA-N-03', 'SATGAS PPKPT', 'unit'],
            ['AMIRA-N-04', 'UNIT PMB DAN PROMOSI', 'unit'],
        ];

        foreach ($units as [$amiraId, $name, $type]) {
            $existing = DB::table('prodis')->whereRaw('UPPER(name) = ?', [strtoupper($name)])->first();
            if ($existing) {
                DB::table('prodis')->where('id', $existing->id)->update([
                    'amira_unit_id' => $amiraId,
                    'unit_type' => $type,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('prodis')->insert([
                    'amira_unit_id' => $amiraId,
                    'name' => $name,
                    'unit_type' => $type,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
};
