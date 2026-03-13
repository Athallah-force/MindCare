<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->string('destination_facility'); // Nama RS/Klinik Tujuan
            $table->string('destination_doctor')->nullable(); // Nama Dokter Tujuan (Opsional)
            $table->text('diagnosis'); // Diagnosis Sementara
            $table->text('reason'); // Alasan Rujukan
            $table->text('notes')->nullable(); // Catatan / Tindakan yang sudah dilakukan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_letters');
    }
};