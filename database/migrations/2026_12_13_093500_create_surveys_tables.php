<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('frequency')->default('Per Tahun'); // Per Semester, Per Tahun, Per Kegiatan
            $table->string('target_respondent')->default('Mahasiswa');
            $table->boolean('needs_prodi')->default(true);
            $table->string('unit_label')->default('Program Studi');
            $table->boolean('is_active')->default(true);
            $table->integer('order_num')->default(0);
            $table->timestamps();
        });

        Schema::create('survey_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->string('section')->nullable();
            $table->text('question_text');
            $table->integer('order_num')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->string('periode')->nullable();
            $table->foreignId('prodi_id')->nullable()->constrained('prodis')->nullOnDelete();
            $table->string('respondent_name')->nullable();
            $table->string('respondent_role')->nullable();
            $table->json('answers');
            $table->text('saran')->nullable();
            $table->timestamps();
        });

        $this->seedAmiSurveys();
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('surveys');
    }

    private function seedAmiSurveys(): void
    {
        $now = now();
        $surveys = [
            [
                'slug' => 'kepuasan-layanan-akademik-sarpras',
                'title' => 'Kepuasan Mahasiswa terhadap Layanan Akademik & Sarpras',
                'description' => 'Instrumen pengukuran kepuasan mahasiswa terhadap layanan administrasi akademik, kemahasiswaan, serta sarana dan prasarana kampus.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Mahasiswa Aktif',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 2,
                'questions' => [
                    ['A. KEANDALAN & DAYA TANGGAP', 'Layanan administrasi akademik (KRS, KHS, surat keterangan, jadwal) berjalan cepat, tepat, dan sesuai prosedur.'],
                    ['A. KEANDALAN & DAYA TANGGAP', 'Staf administrasi prodi/fakultas/BAAK responsif membantu kendala mahasiswa.'],
                    ['B. KEPASTIAN & EMPATI', 'Informasi akademik (kalender akademik, pengumuman, aturan) disampaikan dengan jelas dan mudah diakses.'],
                    ['B. KEPASTIAN & EMPATI', 'Staf melayani mahasiswa dengan ramah, sopan, dan tidak diskriminatif.'],
                    ['C. BUKTI FISIK (SARANA & PRASARANA)', 'Ruang kelas bersih, nyaman, pencahayaan/AC memadai, dan dilengkapi LCD/audio yang berfungsi baik.'],
                    ['C. BUKTI FISIK (SARANA & PRASARANA)', 'Fasilitas umum kampus (toilet, area parkir, tempat ibadah, kantin, keamanan) bersih dan terawat.'],
                ],
            ],
            [
                'slug' => 'evaluasi-bimbingan-pa-skripsi',
                'title' => 'Evaluasi Bimbingan Akademik (PA) & Bimbingan Skripsi/Tugas Akhir',
                'description' => 'Evaluasi efektivitas pembimbingan akademik (PA) dan pembimbingan penyusunan Skripsi/Tugas Akhir mahasiswa.',
                'frequency' => 'Per Semester',
                'target_respondent' => 'Mahasiswa',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 3,
                'questions' => [
                    ['A. BIMBINGAN AKADEMIK (PA)', 'Dosen Pembimbing Akademik (PA) mudah dihubungi dan menyediakan waktu konsultasi rutin.'],
                    ['A. BIMBINGAN AKADEMIK (PA)', 'Dosen PA membantu memantau perkembangan IPK, pengambilan SKS/KRS, dan kendala studi mahasiswa.'],
                    ['B. BIMBINGAN SKRIPSI / TUGAS AKHIR', 'Dosen pembimbing memberikan arahan metodologi, penulisan, dan referensi yang jelas.'],
                    ['B. BIMBINGAN SKRIPSI / TUGAS AKHIR', 'Waktu tunggu koreksi/umpan balik naskah tugas akhir oleh pembimbing wajar dan terjadwal.'],
                    ['B. BIMBINGAN SKRIPSI / TUGAS AKHIR', 'Proses administrasi pengajuan judul, seminar proposal, dan sidang akhir berjalan lancar dan transparan.'],
                ],
            ],
            [
                'slug' => 'kepuasan-layanan-lab-perpus-it',
                'title' => 'Kepuasan Layanan Laboratorium, Perpustakaan, IT & LMS',
                'description' => 'Mengukur kecukupan peralatan praktikum, koleksi pustaka/e-journal, jaringan internet, dan keandalan SIMAK/LMS.',
                'frequency' => 'Per Semester',
                'target_respondent' => 'Mahasiswa & Dosen',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi / Unit',
                'order_num' => 4,
                'questions' => [
                    ['A. LABORATORIUM', 'Peralatan, perangkat lunak, dan bahan praktikum tersedia dalam jumlah dan kondisi yang layak pakai.'],
                    ['A. LABORATORIUM', 'Modul praktikum jelas dan asisten/laboran membantu pelaksanaan praktikum dengan baik.'],
                    ['B. PERPUSTAKAAN', 'Koleksi buku teks, jurnal, dan akses e-journal/repository relevan dengan kebutuhan keilmuan prodi.'],
                    ['B. PERPUSTAKAAN', 'Layanan peminjaman, ruang baca, dan jam operasional perpustakaan memadai.'],
                    ['C. IT & E-LEARNING (LMS)', 'Jaringan internet/Wi-Fi kampus stabil dan menjangkau area belajar.'],
                    ['C. IT & E-LEARNING (LMS)', 'Sistem Informasi Akademik (SIMAK) dan LMS/E-Learning mudah digunakan, stabil, dan minim gangguan.'],
                ],
            ],
            [
                'slug' => 'kepuasan-layanan-kemahasiswaan-karier',
                'title' => 'Kepuasan Layanan Kemahasiswaan & Pengembangan Karier',
                'description' => 'Evaluasi layanan beasiswa, minat-bakat, penalaran, bimbingan konseling, dan pusat karier/kewirausahaan.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Mahasiswa & Ormawa',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 5,
                'questions' => [
                    ['A. LAYANAN KESEJAHTERAAN & BEASISWA', 'Layanan informasi dan pengurusan beasiswa (internal/eksternal) transparan dan mudah diakses.'],
                    ['A. LAYANAN KESEJAHTERAAN & BEASISWA', 'Layanan bimbingan konseling dan kesehatan mahasiswa tersedia serta mudah diakses saat dibutuhkan.'],
                    ['B. MINAT BAKAT & PENGEMBANGAN KARIER', 'Kampus mendukung kegiatan minat, bakat, penalaran ilmiah, dan prestasi mahasiswa (lomba/kompetisi).'],
                    ['B. MINAT BAKAT & PENGEMBANGAN KARIER', 'Pusat karier/kewirausahaan menyediakan informasi lowongan kerja, pelatihan soft skills, atau pembinaan wirausaha yang bermanfaat.'],
                    ['B. MINAT BAKAT & PENGEMBANGAN KARIER', 'Proses pengajuan izin kegiatan dan pendanaan Ormawa/UKM berjalan jelas dan tepat waktu.'],
                ],
            ],
            [
                'slug' => 'kepuasan-dosen-tendik',
                'title' => 'Kepuasan Dosen & Tenaga Kependidikan (Tendik)',
                'description' => 'Survei kepuasan SDM terhadap tata kelola, beban kerja, pengembangan karier, kesejahteraan, dan lingkungan kerja.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Dosen & Tendik',
                'needs_prodi' => true,
                'unit_label' => 'Unit Kerja / Prodi',
                'order_num' => 6,
                'questions' => [
                    ['A. TATA KELOLA & BEBAN KERJA', 'Kebijakan dan tata kelola pimpinan (Rektorat/UPPS/Prodi) transparan, adil, dan akuntabel.'],
                    ['A. TATA KELOLA & BEBAN KERJA', 'Pembagian beban kerja (SKS mengajar/tugas administrasi) proporsional dan sesuai kompetensi.'],
                    ['B. PENGEMBANGAN KARIER & KESEJAHTERAAN', 'Dukungan institusi terhadap pengembangan karier (studi lanjut, sertifikasi, jabatan fungsional, pelatihan) memadai.'],
                    ['B. PENGEMBANGAN KARIER & KESEJAHTERAAN', 'Sistem kompensasi, tunjangan, dan penghargaan kinerja jelas serta dibayarkan tepat waktu.'],
                    ['C. LINGKUNGAN & FASILITAS KERJA', 'Lingkungan kerja kondusif dan fasilitas kerja (ruang dosen/staf, komputer, internet) mendukung produktivitas.'],
                    ['C. LINGKUNGAN & FASILITAS KERJA', 'Suasana komunikasi dan kerja sama antar unit/rekan kerja berjalan harmonis.'],
                ],
            ],
            [
                'slug' => 'kepuasan-layanan-tata-pamong-biro',
                'title' => 'Kepuasan Layanan Tata Pamong & Biro Pusat (APT)',
                'description' => 'Evaluasi efektivitas layanan biro administrasi pusat (BAAK, Keuangan, SDM, dan LPM/SPMI) bagi unit kerja/prodi.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'UPPS / Prodi / Dosen / Tendik',
                'needs_prodi' => true,
                'unit_label' => 'Unit Kerja / Prodi',
                'order_num' => 7,
                'questions' => [
                    ['A. LAYANAN BIRO PUSAT', 'Layanan Biro Administrasi Akademik & Kemahasiswaan (BAAK) mendukung kelancaran operasional prodi.'],
                    ['A. LAYANAN BIRO PUSAT', 'Layanan Biro Keuangan (pengajuan anggaran, pencairan dana kegiatan, SPJ) cepat dan transparan.'],
                    ['A. LAYANAN BIRO PUSAT', 'Layanan Biro SDM/Kepegawaian responsif dalam pengurusan administrasi kepegawaian dan kenaikan pangkat/jabatan.'],
                    ['B. PENJAMINAN MUTU & KOORDINASI', 'Layanan Lembaga Penjaminan Mutu (LPM/SPMI) jelas dalam pendampingan AMI, dokumen mutu, dan akreditasi.'],
                    ['B. PENJAMINAN MUTU & KOORDINASI', 'Koordinasi antar pimpinan unit/fakultas dan biro pusat berjalan efektif.'],
                ],
            ],
            [
                'slug' => 'kepuasan-layanan-lppm',
                'title' => 'Kepuasan Layanan Penelitian & Pengabdian Masyarakat (LPPM)',
                'description' => 'Menilai kepuasan dosen terhadap layanan hibah, pencairan dana, pendampingan publikasi, dan HKI di LPPM.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Dosen (Peneliti/Pelaksana PkM)',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 8,
                'questions' => [
                    ['A. INFORMASI & SELEKSI HIBAH', 'Informasi jadwal, panduan, dan skema hibah penelitian/PkM (internal maupun eksternal) disampaikan tepat waktu.'],
                    ['A. INFORMASI & SELEKSI HIBAH', 'Proses seleksi proposal penelitian dan PkM dilakukan secara objektif dan transparan.'],
                    ['B. PENDANAAN & LUARAN', 'Pencairan dana hibah penelitian/PkM sesuai jadwal dan mekanisme pelaporan keuangan mudah dipahami.'],
                    ['B. PENDANAAN & LUARAN', 'LPPM memberikan pendampingan/insentif untuk publikasi jurnal bereputasi dan pendaftaran HKI/paten.'],
                    ['B. PENDANAAN & LUARAN', 'Sistem informasi/portal pelaporan LPPM mudah digunakan.'],
                ],
            ],
            [
                'slug' => 'pemahaman-vmts',
                'title' => 'Pemahaman Visi, Misi, Tujuan, dan Strategi (VMTS)',
                'description' => 'Mengukur tingkat pemahaman, efektivitas sosialisasi, dan keselarasan aktivitas sivitas akademika dengan VMTS.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Dosen, Tendik, Mahasiswa & Mitra',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi / Unit',
                'order_num' => 9,
                'questions' => [
                    ['A. PUBLIKASI & PEMAHAMAN VMTS', 'Saya mengetahui di mana visi dan misi institusi/program studi dipublikasikan (website, pedoman, ruang publik).'],
                    ['A. PUBLIKASI & PEMAHAMAN VMTS', 'Saya memahami inti dan nilai utama yang terkandung dalam visi, misi, dan tujuan institusi/prodi.'],
                    ['B. SOSIALISASI & IMPLEMENTASI', 'Sosialisasi VMTS oleh pimpinan institusi/prodi dilakukan secara rutin melalui media yang efektif.'],
                    ['B. SOSIALISASI & IMPLEMENTASI', 'Kegiatan akademik, penelitian, atau pekerjaan saya sehari-hari selaras dan mendukung pencapaian VMTS.'],
                    ['B. SOSIALISASI & IMPLEMENTASI', 'Kurikulum dan program kerja prodi/institusi mencerminkan visi keilmuan yang ditetapkan.'],
                ],
            ],
            [
                'slug' => 'tracer-study-alumni',
                'title' => 'Tracer Study Alumni',
                'description' => 'Penelusuran alumni terkait masa tunggu kerja, keselarasan bidang kerja, dan evaluasi relevansi kompetensi kuliah.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Alumni',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi Asal',
                'order_num' => 10,
                'questions' => [
                    ['A. RELEVANSI KOMPETENSI & KURIKULUM', 'Kompetensi keilmuan (teori dan praktik) yang diperoleh selama kuliah bermanfaat dalam pekerjaan saat ini.'],
                    ['A. RELEVANSI KOMPETENSI & KURIKULUM', 'Pembelajaran soft skills (komunikasi, kerja tim, kepemimpinan) selama kuliah mendukung kesiapan kerja.'],
                    ['A. RELEVANSI KOMPETENSI & KURIKULUM', 'Kurikulum program studi relevan dengan kebutuhan dunia usaha/industri saat ini.'],
                    ['B. PROSES TRANSISI & LAYANAN ALUMNI', 'Pembekalan karier, magang, atau informasi lowongan kerja dari kampus membantu memperoleh pekerjaan pertama.'],
                    ['B. PROSES TRANSISI & LAYANAN ALUMNI', 'Kualitas layanan pengurusan ijazah, transkrip, dan legalisir bagi alumni berjalan baik dan cepat.'],
                ],
            ],
            [
                'slug' => 'kepuasan-pengguna-lulusan',
                'title' => 'Kepuasan Pengguna Lulusan (Stakeholder / Perusahaan)',
                'description' => 'Penilaian instansi/perusahaan pengguna alumni berdasarkan 7 aspek kompetensi standar BAN-PT/LAM.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Pengguna Lulusan / HRD',
                'needs_prodi' => true,
                'unit_label' => 'Prodi Asal Lulusan',
                'order_num' => 11,
                'questions' => [
                    ['A. ETIKA & KOMPETENSI KEAHLIAN', 'Etika dan integritas lulusan dalam bekerja (disiplin, tanggung jawab, kejujuran).'],
                    ['A. ETIKA & KOMPETENSI KEAHLIAN', 'Keahlian pada bidang ilmu (kompetensi profesional/teknis sesuai bidang kerja).'],
                    ['B. BAHASA, IT & KOMUNIKASI', 'Kemampuan berbahasa asing (terutama Bahasa Inggris) dalam konteks pekerjaan.'],
                    ['B. BAHASA, IT & KOMUNIKASI', 'Penggunaan teknologi informasi dan adaptasi terhadap perangkat digital kerja.'],
                    ['B. BAHASA, IT & KOMUNIKASI', 'Kemampuan berkomunikasi secara lisan maupun tulisan.'],
                    ['C. KOLABORASI & PENGEMBANGAN DIRI', 'Kemampuan kerja sama tim dan kolaborasi lintas bagian.'],
                    ['C. KOLABORASI & PENGEMBANGAN DIRI', 'Pengembangan diri (inisiatif belajar, kepemimpinan, dan pemecahan masalah).'],
                ],
            ],
            [
                'slug' => 'kepuasan-mitra-kerjasama',
                'title' => 'Kepuasan Mitra Kerja Sama (MoU / MoA / IA)',
                'description' => 'Evaluasi kepuasan mitra eksternal terhadap pelaksanaan kerja sama bidang Pendidikan, Penelitian, dan PkM.',
                'frequency' => 'Per Tahun',
                'target_respondent' => 'Mitra Kerja Sama',
                'needs_prodi' => false,
                'unit_label' => 'Nama Instansi / Mitra',
                'order_num' => 12,
                'questions' => [
                    ['A. KOMUNIKASI & PELAKSANAAN', 'Komunikasi dan koordinasi dengan tim pengelola kerja sama kampus berjalan responsif dan profesional.'],
                    ['A. KOMUNIKASI & PELAKSANAAN', 'Pelaksanaan kegiatan sesuai dengan ruang lingkup dan jadwal yang disepakati dalam MoU/MoA/IA.'],
                    ['B. KUALITAS & KEBERLANJUTAN', 'Kualitas kontribusi dosen/mahasiswa dalam kegiatan kerja sama (penelitian, PkM, magang, atau pelatihan) memenuhi harapan mitra.'],
                    ['B. KUALITAS & KEBERLANJUTAN', 'Kerja sama ini memberikan manfaat nyata dan berkelanjutan bagi kedua belah pihak.'],
                    ['B. KUALITAS & KEBERLANJUTAN', 'Mitra bersedia melanjutkan atau memperluas ruang lingkup kerja sama di masa mendatang.'],
                ],
            ],
            [
                'slug' => 'evaluasi-program-mbkm-magang',
                'title' => 'Evaluasi Program MBKM / Magang / KKN / Praktik Kerja',
                'description' => 'Penilaian pelaksanaan pembelajaran di luar kampus (MBKM, Magang, KKN) dari sisi mahasiswa dan mitra/DUDI.',
                'frequency' => 'Per Kegiatan',
                'target_respondent' => 'Mahasiswa, DPL & Mitra/DUDI',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 13,
                'questions' => [
                    ['A. PERSIAPAN & PENDAMPINGAN', 'Pembekalan, prosedur administrasi, dan kejelasan konversi SKS program MBKM/Magang/KKN memadai sebelum kegiatan.'],
                    ['A. PERSIAPAN & PENDAMPINGAN', 'Dosen pembimbing (DPL) dan pembimbing lapangan (mitra) memberikan arahan dan pemantauan secara rutin.'],
                    ['B. RELEVANSI & KINERJA', 'Pengalaman di lapangan relevan dengan capaian pembelajaran prodi dan meningkatkan kesiapan kerja.'],
                    ['B. RELEVANSI & KINERJA', 'Mahasiswa menunjukkan etika kerja, kedisiplinan, dan kemampuan adaptasi yang baik selama kegiatan.'],
                    ['B. RELEVANSI & KINERJA', 'Kesesuaian fasilitas dan dukungan di lokasi mitra menunjang keberhasilan program.'],
                ],
            ],
            [
                'slug' => 'peninjauan-kurikulum-needs-assessment',
                'title' => 'Peninjauan Kurikulum / Needs Assessment (Stakeholder)',
                'description' => 'Survei masukan pemangku kepentingan eksternal untuk pemutakhiran kurikulum (OBE) Program Studi.',
                'frequency' => 'Per Kegiatan',
                'target_respondent' => 'User, Alumni, Asosiasi & Pakar',
                'needs_prodi' => true,
                'unit_label' => 'Program Studi',
                'order_num' => 14,
                'questions' => [
                    ['A. RELEVANSI PROFIL & CPL', 'Profil lulusan dan Capaian Pembelajaran Lulusan (CPL) prodi masih relevan dengan kebutuhan pasar kerja saat ini.'],
                    ['A. RELEVANSI PROFIL & CPL', 'Struktur mata kuliah dan bobot SKS teori vs praktik sudah seimbang membentuk kompetensi lulusan.'],
                    ['B. PEMUTAKHIRAN MATERI & SOFT SKILLS', 'Materi perkuliahan telah mengakomodasi perkembangan teknologi, regulasi, dan tren industri terkini.'],
                    ['B. PEMUTAKHIRAN MATERI & SOFT SKILLS', 'Porsi pengembangan soft skills, sertifikasi keahlian, dan praktik lapangan dalam kurikulum sudah memadai.'],
                    ['B. PEMUTAKHIRAN MATERI & SOFT SKILLS', 'Keterlibatan praktisi/industri dalam proses pembelajaran dan penyusunan kurikulum sudah dirasakan manfaatnya.'],
                ],
            ],
        ];

        foreach ($surveys as $s) {
            $questions = $s['questions'];
            unset($s['questions']);
            $s['is_active'] = true;
            $s['created_at'] = $now;
            $s['updated_at'] = $now;

            $surveyId = DB::table('surveys')->insertGetId($s);

            foreach ($questions as $idx => [$section, $text]) {
                DB::table('survey_questions')->insert([
                    'survey_id' => $surveyId,
                    'section' => $section,
                    'question_text' => $text,
                    'order_num' => $idx + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
};
