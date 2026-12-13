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
        'answers',
        'saran',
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
}
