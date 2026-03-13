<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Menambahkan kolom time
        Schema::table('appointments', function (Blueprint $table) {
            $table->time('time')->nullable()->after('schedule_id');
        });

        // 2. Memperbarui kolom status untuk menambahkan 'awaiting_payment'
        // Kita menggunakan raw SQL karena mengubah ENUM melalui Schema Builder terkadang memiliki keterbatasan di beberapa driver DB
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'completed', 'cancelled', 'awaiting_payment') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('time');
        });

        // Mengembalikan enum ke kondisi awal
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL");
    }
};
