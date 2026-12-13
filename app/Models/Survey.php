<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'frequency',
        'target_respondent',
        'needs_prodi',
        'unit_label',
        'is_active',
        'order_num',
    ];

    protected $casts = [
        'needs_prodi' => 'boolean',
        'is_active' => 'boolean',
    ];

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
