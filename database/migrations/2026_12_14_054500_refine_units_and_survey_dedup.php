<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Sesuaikan nama resmi Unit Karier dan Alumni serta tambahkan Unit Kemahasiswaan
        DB::table('prodis')
            ->where('amira_unit_id', 'AMIRA-N-02')
            ->update(['name' => 'UNIT KARIER DAN ALUMNI', 'updated_at' => $now]);

        if (!DB::table('prodis')->whereRaw('UPPER(name) = ?', ['UNIT KEMAHASISWAAN'])->exists()) {
            DB::table('prodis')->insert([
                'amira_unit_id' => 'AMIRA-N-05',
                'name' => 'UNIT KEMAHASISWAAN',
                'unit_type' => 'unit',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 2. Tambah nim_hash untuk pencegahan pengisian ganda (IS-07, dll.)
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->string('nim_hash', 64)->nullable()->after('respondent_role');
            $table->unique(['survey_id', 'periode', 'nim_hash'], 'survey_responses_dedup_unique');
        });
    }

    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropUnique('survey_responses_dedup_unique');
            $table->dropColumn('nim_hash');
        });
    }
};
