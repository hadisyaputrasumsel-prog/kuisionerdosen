<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracer_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_response_id')->constrained('survey_responses')->cascadeOnDelete();
            $table->foreignId('prodi_id')->nullable()->constrained('prodis')->nullOnDelete();
            $table->string('periode', 100)->nullable();

            // Identitas lulusan
            $table->string('nim', 40);
            $table->string('nama', 150);
            $table->unsignedSmallInteger('tahun_masuk');
            $table->unsignedSmallInteger('tahun_lulus');
            $table->string('kontak', 150);

            // Status & pencarian kerja
            $table->string('status_kerja', 40);
            $table->unsignedTinyInteger('bulan_mulai_cari_kerja')->nullable();
            $table->unsignedSmallInteger('jumlah_lamaran')->nullable();
            $table->decimal('waktu_tunggu_bulan', 5, 1)->nullable();

            // Data pekerjaan
            $table->string('nama_tempat_kerja', 200)->nullable();
            $table->string('jabatan', 150)->nullable();
            $table->string('jenis_instansi', 80)->nullable();
            $table->string('tingkat_tempat_kerja', 30)->nullable();
            $table->string('sertifikat_kompetensi', 200)->nullable();
            $table->string('rentang_pendapatan', 80)->nullable();
            $table->string('keeratan_bidang', 30)->nullable();
            $table->string('tingkat_pendidikan_sesuai', 40)->nullable();

            // Data wirausaha
            $table->string('nama_usaha', 200)->nullable();
            $table->string('bidang_usaha', 150)->nullable();
            $table->unsignedSmallInteger('tahun_mulai_usaha')->nullable();
            $table->unsignedInteger('jumlah_karyawan')->nullable();

            // Data studi lanjut
            $table->string('nama_pt_lanjut', 200)->nullable();
            $table->string('prodi_lanjut', 150)->nullable();
            $table->string('jenjang_lanjut', 30)->nullable();
            $table->string('sumber_biaya', 80)->nullable();

            // Kompetensi dikuasai vs dibutuhkan (skala 1-5 Kemdiktisaintek)
            $table->json('kompetensi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_responses');
    }
};
