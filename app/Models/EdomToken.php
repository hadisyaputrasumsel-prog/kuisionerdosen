<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EdomToken extends Model
{
    protected $fillable = [
        'jadwal_id',
        'token',
        'used_at',
    ];

    protected $casts = [
        'used_at' => 'datetime',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}
