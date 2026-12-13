<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->unsignedInteger('target_populasi')->nullable()->after('version');
            $table->unsignedTinyInteger('min_response_pct')->nullable()->after('target_populasi');
        });

        // Standar SM-USS-26-PD-01: Tracer study minimal 30%
        DB::table('surveys')->where('kode_instrumen', 'IS-USS-26-04')->update([
            'min_response_pct' => 30,
        ]);
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn(['target_populasi', 'min_response_pct']);
        });
    }
};
