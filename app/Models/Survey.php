<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'kode_instrumen',
        'slug',
        'title',
        'description',
        'frequency',
        'target_respondent',
        'needs_prodi',
        'unit_label',
        'is_active',
        'order_num',
        'skala_maks',
        'version',
        'target_populasi',
        'min_response_pct',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'needs_prodi' => 'boolean',
        'is_active' => 'boolean',
        'skala_maks' => 'integer',
        'version' => 'integer',
        'target_populasi' => 'integer',
        'min_response_pct' => 'integer',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function isCurrentlyOpen(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        $now = now();
        if ($this->opened_at && $now->lt($this->opened_at)) {
            return false;
        }
        if ($this->closed_at && $now->gt($this->closed_at)) {
            return false;
        }
        return true;
    }

    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class)->orderBy('order_num');
    }

    public function activeQuestions()
    {
        return $this->hasMany(SurveyQuestion::class)->where('is_active', true)->orderBy('order_num');
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }
}
