<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TracerResponse extends Model
{
    protected $fillable = [
        'survey_response_id',
        'prodi_id',
        'periode',
        'nim',
        'nama',
        'tahun_masuk',
        'tahun_lulus',
        'kontak',
        'status_kerja',
        'bulan_mulai_cari_kerja',
        'jumlah_lamaran',
        'waktu_tunggu_bulan',
        'nama_tempat_kerja',
        'jabatan',
        'jenis_instansi',
        'tingkat_tempat_kerja',
        'sertifikat_kompetensi',
        'rentang_pendapatan',
        'keeratan_bidang',
        'tingkat_pendidikan_sesuai',
        'nama_usaha',
        'bidang_usaha',
        'tahun_mulai_usaha',
        'jumlah_karyawan',
        'nama_pt_lanjut',
        'prodi_lanjut',
        'jenjang_lanjut',
        'sumber_biaya',
        'kompetensi',
    ];

    protected $casts = [
        'kompetensi' => 'array',
        'waktu_tunggu_bulan' => 'float',
    ];

    public function surveyResponse()
    {
        return $this->belongsTo(SurveyResponse::class);
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }
}
