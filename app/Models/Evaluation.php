<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'jadwal_id',
        'nim_hash',
        'skala_maks',
        'answers',
        'saran',
    ];

    protected $hidden = [
        'nim_hash',
    ];

    protected $casts = [
        'answers' => 'array',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}
