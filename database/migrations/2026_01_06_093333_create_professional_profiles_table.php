<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('professional_profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->string('no_str');
    $table->string('no_sipp');
    $table->string('url_dokumen')->nullable();
    $table->text('bio')->nullable();
    $table->decimal('harga_sesi', 12, 2);
    $table->boolean('is_verified')->default(false);
    $table->boolean('is_active')->default(true);
    $table->decimal('saldo_pendapatan', 12, 2)->default(0);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_profiles');
    }
};
