<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('super_admin')->after('email');
            $table->foreignId('prodi_id')->nullable()->after('role')->constrained('prodis')->nullOnDelete();
        });

        Schema::table('surveys', function (Blueprint $table) {
            $table->unsignedSmallInteger('version')->default(1)->after('skala_maks');
        });

        Schema::table('survey_responses', function (Blueprint $table) {
            $table->unsignedSmallInteger('survey_version')->default(1)->after('skala_maks');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('subject_type', 80)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');

        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn('survey_version');
        });

        Schema::table('surveys', function (Blueprint $table) {
            $table->dropColumn('version');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prodi_id');
            $table->dropColumn('role');
        });
    }
};
