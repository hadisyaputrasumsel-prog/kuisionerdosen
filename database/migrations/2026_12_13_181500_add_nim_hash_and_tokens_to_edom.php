<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->string('nim_hash', 64)->nullable()->after('jadwal_id');
            $table->unique(['jadwal_id', 'nim_hash'], 'evaluations_jadwal_nim_unique');
        });

        Schema::create('edom_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->string('token', 32)->unique();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edom_tokens');

        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropUnique('evaluations_jadwal_nim_unique');
            $table->dropColumn('nim_hash');
        });
    }
};
