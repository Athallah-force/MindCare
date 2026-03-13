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
        Schema::table('appointments', function (Blueprint $table) {
            $table->decimal('amount', 12, 2)->nullable()->after('status')->comment('Harga sesi saat transaksi');
            $table->decimal('admin_fee', 12, 2)->nullable()->after('amount')->comment('Potongan platform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['amount', 'admin_fee']);
        });
    }
};