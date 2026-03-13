<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professional_profiles', function (Blueprint $table) {
            $table->string('dokumen_str')->nullable()->after('no_str');
            $table->string('dokumen_sipp')->nullable()->after('no_sipp');
        });
    }

    public function down(): void
    {
        Schema::table('professional_profiles', function (Blueprint $table) {
            $table->dropColumn(['dokumen_str', 'dokumen_sipp']);
        });
    }
};
