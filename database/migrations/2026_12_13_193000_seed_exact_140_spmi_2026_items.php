<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Perbarui 17 butir EDOM (IS-USS-26-01) sesuai berkas resmi
        $edomItems = array (
  0 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Dosen menjelaskan RPS, capaian pembelajaran mata kuliah, dan kontrak kuliah pada awal semester.',
  ),
  1 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Dosen hadir dan memulai perkuliahan tepat waktu sesuai jadwal.',
  ),
  2 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Perkuliahan terlaksana sesuai jumlah pertemuan dalam RPS, termasuk pertemuan pengganti.',
  ),
  3 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Materi yang diajarkan sesuai RPS dan mutakhir.',
  ),
  4 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Dosen menjelaskan materi secara sistematis dan mudah dipahami.',
  ),
  5 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Dosen menguasai materi perkuliahan dan praktikum.',
  ),
  6 => 
  array (
    'section' => 'A. Perencanaan dan pelaksanaan perkuliahan',
    'text' => 'Dosen menjawab pertanyaan mahasiswa dengan jelas.',
  ),
  7 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Dosen menggunakan diskusi, latihan soal, atau studi kasus yang membantu pemahaman.',
  ),
  8 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Dosen memanfaatkan LMS/SIMAK dan media pembelajaran interaktif.',
  ),
  9 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Bahan ajar dan referensi utama diinformasikan dan dapat diakses.',
  ),
  10 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Dosen mengaitkan materi dengan hasil penelitian atau PkM.',
  ),
  11 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Dosen memotivasi mahasiswa untuk belajar, berkarya, dan meneliti.',
  ),
  12 => 
  array (
    'section' => 'B. Metode dan suasana belajar',
    'text' => 'Dosen bersikap adil, menghargai, dan tidak diskriminatif.',
  ),
  13 => 
  array (
    'section' => 'C. Penilaian',
    'text' => 'Kriteria dan bobot penilaian dijelaskan sejak awal perkuliahan.',
  ),
  14 => 
  array (
    'section' => 'C. Penilaian',
    'text' => 'Tugas, kuis, dan ujian sesuai dengan materi yang diajarkan.',
  ),
  15 => 
  array (
    'section' => 'C. Penilaian',
    'text' => 'Dosen memberikan umpan balik atas tugas dan hasil ujian.',
  ),
  16 => 
  array (
    'section' => 'C. Penilaian',
    'text' => 'Secara keseluruhan, pembelajaran mata kuliah ini bermanfaat bagi saya.',
  ),
);

        if (DB::table('evaluations')->count() === 0) {
            DB::table('questions')->delete();
        } else {
            DB::table('questions')->update(['is_active' => false, 'updated_at' => $now]);
        }

        foreach ($edomItems as $idx => $item) {
            DB::table('questions')->insert([
                'section' => $item['section'],
                'question_text' => $item['text'],
                'order_num' => $idx + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 2. Perbarui 123 butir survei IS-USS-26-02 s.d. IS-USS-26-16 sesuai berkas resmi
        $surveyItems = array (
  'IS-USS-26-02' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan administrasi akademik (KRS, KHS, transkrip, surat keterangan) cepat.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan administrasi akademik sesuai prosedur dan tanpa pungutan tidak resmi.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Staf administrasi prodi, fakultas, dan BAAK sigap membantu kendala mahasiswa.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Staf melayani dengan ramah, sopan, dan tidak diskriminatif.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Informasi akademik (kalender, pengumuman, peraturan) jelas dan mudah diakses.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan keuangan (informasi biaya, pembayaran, dispensasi) jelas dan mudah.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Ruang kelas bersih dan nyaman.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Peralatan kelas (LCD, audio, pendingin ruangan) berfungsi baik.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Fasilitas umum (toilet, parkir, tempat ibadah, kantin) bersih dan terawat.',
    ),
    9 => 
    array (
      'section' => 'UMUM',
      'text' => 'Fasilitas kampus mudah diakses penyandang disabilitas.',
    ),
    10 => 
    array (
      'section' => 'UMUM',
      'text' => 'Keluhan mahasiswa mudah disampaikan dan ditindaklanjuti.',
    ),
  ),
  'IS-USS-26-03' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Etika dan integritas.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Keahlian pada bidang ilmu (kompetensi utama).',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kemampuan berbahasa Inggris.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Penggunaan teknologi informasi.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kemampuan berkomunikasi.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kerja sama tim.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pengembangan diri.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Jiwa kewirausahaan dan inisiatif.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Secara keseluruhan, kinerja lulusan USS memenuhi harapan instansi.',
    ),
  ),
  'IS-USS-26-04' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kompetensi keilmuan yang diperoleh selama kuliah bermanfaat dalam pekerjaan.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pembelajaran soft skills (komunikasi, kerja tim, kepemimpinan) mendukung kesiapan kerja.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kurikulum program studi relevan dengan kebutuhan dunia kerja.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pembekalan karier dan informasi lowongan dari kampus membantu memperoleh pekerjaan pertama.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan ijazah, transkrip, dan legalisir bagi alumni cepat dan mudah.',
    ),
  ),
  'IS-USS-26-05' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kegiatan sesuai dengan kebutuhan mitra/masyarakat.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kegiatan terlaksana sesuai ruang lingkup dan jadwal yang disepakati.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Komunikasi dan koordinasi dengan pengelola USS cepat dan profesional.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Dosen pelaksana kompeten dan profesional.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Mahasiswa yang terlibat menunjukkan sikap dan kinerja yang baik.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Luaran kegiatan bermanfaat nyata bagi mitra/masyarakat.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Luaran kegiatan dapat dimanfaatkan secara berkelanjutan.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Mitra bersedia melanjutkan atau memperluas kerja sama.',
    ),
  ),
  'IS-USS-26-06' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Tugas dan beban kerja saya jelas.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Beban kerja proporsional dan sesuai kompetensi.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kebijakan dan tata kelola pimpinan transparan dan adil.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kesempatan pengembangan karier, sertifikasi, dan studi lanjut tersedia.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Dukungan penelitian, PkM, dan publikasi memadai (tenaga kependidikan memilih TB).',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Sistem penilaian kinerja adil.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Gaji, honorarium, dan tunjangan dibayarkan tepat waktu.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Penghargaan atas kinerja jelas.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Sarana kerja (ruang, komputer, internet) memadai.',
    ),
    9 => 
    array (
      'section' => 'UMUM',
      'text' => 'Lingkungan kerja aman, sehat, dan bebas kekerasan.',
    ),
    10 => 
    array (
      'section' => 'UMUM',
      'text' => 'Komunikasi dan kerja sama antarunit berjalan baik.',
    ),
  ),
  'IS-USS-26-07' => 
  array (
    0 => 
    array (
      'section' => 'A. Pembimbing akademik (semua mahasiswa)',
      'text' => 'Dosen PA mudah dihubungi dan menyediakan waktu konsultasi.',
    ),
    1 => 
    array (
      'section' => 'A. Pembimbing akademik (semua mahasiswa)',
      'text' => 'Dosen PA membantu perencanaan studi dan pengisian KRS.',
    ),
    2 => 
    array (
      'section' => 'A. Pembimbing akademik (semua mahasiswa)',
      'text' => 'Dosen PA memantau IPK dan kendala studi saya.',
    ),
    3 => 
    array (
      'section' => 'B. Pembimbing tugas akhir',
      'text' => 'Pembimbing memberi arahan metodologi dan penulisan yang jelas.',
    ),
    4 => 
    array (
      'section' => 'B. Pembimbing tugas akhir',
      'text' => 'Bimbingan berlangsung rutin, paling sedikit 8 kali.',
    ),
    5 => 
    array (
      'section' => 'B. Pembimbing tugas akhir',
      'text' => 'Umpan balik atas naskah diberikan dalam waktu wajar.',
    ),
    6 => 
    array (
      'section' => 'B. Pembimbing tugas akhir',
      'text' => 'Pembimbing menekankan etika penelitian dan pencegahan plagiarisme.',
    ),
    7 => 
    array (
      'section' => 'B. Pembimbing tugas akhir',
      'text' => 'Administrasi pengajuan judul, seminar, dan sidang berjalan lancar dan transparan.',
    ),
  ),
  'IS-USS-26-08' => 
  array (
    0 => 
    array (
      'section' => 'A. Laboratorium',
      'text' => 'Peralatan dan bahan praktikum memadai dan layak pakai.',
    ),
    1 => 
    array (
      'section' => 'A. Laboratorium',
      'text' => 'Modul praktikum jelas dan laboran/asisten membantu dengan baik.',
    ),
    2 => 
    array (
      'section' => 'A. Laboratorium',
      'text' => 'Laboratorium menerapkan keselamatan dan kesehatan kerja (K3).',
    ),
    3 => 
    array (
      'section' => 'B. Perpustakaan',
      'text' => 'Koleksi buku, jurnal, dan e-resources relevan dengan kebutuhan prodi.',
    ),
    4 => 
    array (
      'section' => 'B. Perpustakaan',
      'text' => 'Layanan peminjaman, ruang baca, dan jam layanan memadai.',
    ),
    5 => 
    array (
      'section' => 'C. Teknologi informasi',
      'text' => 'Internet/Wi-Fi kampus stabil dan menjangkau area belajar.',
    ),
    6 => 
    array (
      'section' => 'C. Teknologi informasi',
      'text' => 'SIMAK mudah digunakan dan stabil.',
    ),
    7 => 
    array (
      'section' => 'C. Teknologi informasi',
      'text' => 'LMS/e-learning mudah digunakan dan stabil.',
    ),
    8 => 
    array (
      'section' => 'C. Teknologi informasi',
      'text' => 'Layanan bantuan TI cepat menangani kendala.',
    ),
  ),
  'IS-USS-26-09' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Informasi dan pengurusan beasiswa transparan dan mudah.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan bimbingan konseling mudah diakses.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan kesehatan mahasiswa mudah diakses.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kampus mendukung kegiatan minat, bakat, dan penalaran.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kampus mendukung prestasi dan keikutsertaan lomba (pembinaan dan pendanaan).',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pengajuan izin kegiatan dan dana Ormawa/UKM jelas dan tepat waktu (bukan pengurus memilih TB).',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan karier (informasi lowongan, pelatihan soft skills) bermanfaat.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pembinaan kewirausahaan bermanfaat.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan bagi mahasiswa penyandang disabilitas tersedia.',
    ),
  ),
  'IS-USS-26-10' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan BAAK mendukung kelancaran operasional prodi.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan Biro Keuangan (anggaran, pencairan, SPJ) cepat dan transparan.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan Biro SDM cepat dalam administrasi kepegawaian dan jabatan fungsional.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan BAUK (umum dan perlengkapan) responsif.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan UPT TIK menangani kebutuhan sistem dan jaringan.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan Kantor Kerjasama memfasilitasi kerja sama.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan LPMA jelas dalam pendampingan SPMI, AMI, dan akreditasi.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Koordinasi antara pimpinan, fakultas, dan biro berjalan efektif.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kebijakan dan keputusan pimpinan dikomunikasikan dengan jelas.',
    ),
  ),
  'IS-USS-26-11' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Informasi skema hibah internal dan eksternal disampaikan tepat waktu.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Seleksi proposal penelitian dan PkM objektif dan transparan.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pencairan dana hibah sesuai jadwal.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pelaporan kegiatan dan keuangan mudah dipahami.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pendampingan publikasi bereputasi memadai.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan Sentra KI membantu pendaftaran kekayaan intelektual.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Layanan telaah etik penelitian (KEP USS) jelas dan tepat waktu.',
    ),
    7 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pengelolaan jurnal USS mendukung publikasi dosen.',
    ),
    8 => 
    array (
      'section' => 'UMUM',
      'text' => 'Portal atau sistem informasi LPPM mudah digunakan.',
    ),
  ),
  'IS-USS-26-12' => 
  array (
    0 => 
    array (
      'section' => 'A. Semua responden',
      'text' => 'Saya mengetahui tempat visi dan misi USS/prodi dipublikasikan.',
    ),
    1 => 
    array (
      'section' => 'A. Semua responden',
      'text' => 'Saya memahami visi, misi, dan tujuan USS/prodi.',
    ),
    2 => 
    array (
      'section' => 'A. Semua responden',
      'text' => 'Sosialisasi VMTS dilakukan secara rutin melalui media yang efektif.',
    ),
    3 => 
    array (
      'section' => 'B. Mahasiswa, dosen, dan tenaga kependidikan',
      'text' => 'Kegiatan saya sehari-hari mendukung pencapaian VMTS.',
    ),
    4 => 
    array (
      'section' => 'B. Mahasiswa, dosen, dan tenaga kependidikan',
      'text' => 'Kurikulum dan program kerja mencerminkan visi keilmuan prodi.',
    ),
    5 => 
    array (
      'section' => 'C. Mitra dan alumni',
      'text' => 'Program USS/prodi relevan dengan kebutuhan pemangku kepentingan.',
    ),
  ),
  'IS-USS-26-13' => 
  array (
    0 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'Pembekalan dan prosedur administrasi jelas sebelum kegiatan.',
    ),
    1 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'Ketentuan konversi SKS jelas.',
    ),
    2 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'DPL memberi arahan dan pemantauan secara rutin.',
    ),
    3 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'Pembimbing lapangan memberi arahan secara rutin.',
    ),
    4 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'Kegiatan relevan dengan capaian pembelajaran prodi.',
    ),
    5 => 
    array (
      'section' => 'A. Diisi mahasiswa',
      'text' => 'Kegiatan meningkatkan kesiapan kerja saya.',
    ),
    6 => 
    array (
      'section' => 'B. Diisi DPL dan mitra/DUDI',
      'text' => 'Mahasiswa menunjukkan etika kerja dan disiplin.',
    ),
    7 => 
    array (
      'section' => 'B. Diisi DPL dan mitra/DUDI',
      'text' => 'Mahasiswa mampu beradaptasi dan bekerja sama.',
    ),
    8 => 
    array (
      'section' => 'B. Diisi DPL dan mitra/DUDI',
      'text' => 'Koordinasi dengan prodi/USS berjalan baik.',
    ),
    9 => 
    array (
      'section' => 'B. Diisi DPL dan mitra/DUDI',
      'text' => 'Fasilitas dan dukungan di lokasi kegiatan memadai.',
    ),
  ),
  'IS-USS-26-14' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Profil lulusan dan CPL relevan dengan kebutuhan dunia kerja.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Struktur mata kuliah dan bobot SKS teori–praktik seimbang.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Materi mengakomodasi perkembangan teknologi, regulasi, dan industri.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Porsi soft skills, sertifikasi kompetensi, dan praktik lapangan memadai.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Keterlibatan praktisi dalam pembelajaran memadai.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kurikulum mendukung kewirausahaan dan pembelajaran di luar prodi.',
    ),
  ),
  'IS-USS-26-15' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Saya merasa aman di lingkungan kampus.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Saya mengetahui keberadaan Satgas PPKPT dan cara menghubunginya.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Saya mengetahui cara melaporkan kekerasan.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Saya percaya laporan akan ditangani secara rahasia dan adil.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Kampus melakukan sosialisasi pencegahan kekerasan secara berkala.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Lingkungan kampus bebas dari perundungan, diskriminasi, dan intoleransi.',
    ),
  ),
  'IS-USS-26-16' => 
  array (
    0 => 
    array (
      'section' => 'UMUM',
      'text' => 'Informasi PMB (jalur, biaya, jadwal) jelas dan mudah diakses.',
    ),
    1 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pendaftaran daring mudah dilakukan.',
    ),
    2 => 
    array (
      'section' => 'UMUM',
      'text' => 'Petugas PMB cepat dan ramah.',
    ),
    3 => 
    array (
      'section' => 'UMUM',
      'text' => 'Proses seleksi transparan.',
    ),
    4 => 
    array (
      'section' => 'UMUM',
      'text' => 'Pengumuman hasil seleksi tepat waktu.',
    ),
    5 => 
    array (
      'section' => 'UMUM',
      'text' => 'Proses daftar ulang mudah dan jelas.',
    ),
    6 => 
    array (
      'section' => 'UMUM',
      'text' => 'Informasi beasiswa jalur PMB jelas.',
    ),
  ),
);

        foreach ($surveyItems as $kode => $items) {
            $survey = DB::table('surveys')->where('kode_instrumen', $kode)->first();
            if (!$survey) {
                continue;
            }

            $hasResponses = DB::table('survey_responses')->where('survey_id', $survey->id)->exists();
            if (!$hasResponses) {
                DB::table('survey_questions')->where('survey_id', $survey->id)->delete();
            } else {
                DB::table('survey_questions')->where('survey_id', $survey->id)->update([
                    'is_active' => false,
                    'updated_at' => $now,
                ]);
            }

            foreach ($items as $idx => $item) {
                $condKey = null;
                $condVal = null;
                if ($kode === 'IS-USS-26-07' && stripos($item['section'], 'B.') === 0) {
                    $condKey = 'sedang_ta';
                    $condVal = 'ya';
                } elseif ($kode === 'IS-USS-26-13' && stripos($item['section'], 'A.') === 0) {
                    $condKey = 'respondent_role';
                    $condVal = 'Mahasiswa';
                } elseif ($kode === 'IS-USS-26-13' && stripos($item['section'], 'B.') === 0) {
                    $condKey = 'respondent_role';
                    $condVal = 'Dosen Pembimbing Lapangan (DPL)|Mitra / DUDI';
                }

                DB::table('survey_questions')->insert([
                    'survey_id' => $survey->id,
                    'section' => $item['section'],
                    'condition_key' => $condKey,
                    'condition_value' => $condVal,
                    'question_text' => $item['text'],
                    'order_num' => $idx + 1,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tidak menghapus data butir resmi secara paksa saat rollback
    }
};