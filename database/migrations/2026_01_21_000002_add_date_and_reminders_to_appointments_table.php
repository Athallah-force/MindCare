<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Menambahkan tanggal spesifik untuk keperluan pengingat
            $table->date('date')->nullable()->after('schedule_id');
            // Flag untuk mencegah notifikasi ganda
            $table->boolean('reminder_h1_sent')->default(false)->after('resep_digital');
            $table->boolean('reminder_1h_sent')->default(false)->after('reminder_h1_sent');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['date', 'reminder_h1_sent', 'reminder_1h_sent']);
        });
    }
};