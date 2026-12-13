<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['amira_unit_id', 'name', 'unit_type'];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
