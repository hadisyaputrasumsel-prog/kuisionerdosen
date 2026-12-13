<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $fillable = [
        'survey_id',
        'periode',
        'prodi_id',
        'respondent_name',
        'respondent_role',
        'nim_hash',
        'skala_maks',
        'survey_version',
        'answers',
        'saran',
    ];

    protected $hidden = [
        'nim_hash',
    ];

    protected $casts = [
        'answers' => 'array',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function tracerResponse()
    {
        return $this->hasOne(TracerResponse::class);
    }
}
