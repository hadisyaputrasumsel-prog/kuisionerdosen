<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $fillable = ['name', 'frequency', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function activeNamesFor(string $frequency): array
    {
        $names = static::where('is_active', true)
            ->where('frequency', $frequency)
            ->pluck('name')
            ->toArray();

        if (count($names) === 0) {
            $names = static::where('is_active', true)->pluck('name')->toArray();
        }

        return $names;
    }
}
