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
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->renameColumn('jumlah', 'amount');
            $table->renameColumn('bank_tujuan', 'bank_name');
            $table->string('account_number')->after('bank_name');
            $table->string('account_name')->after('account_number');
            $table->timestamp('requested_at')->nullable()->after('status');
        });

        // Memperbarui kolom ENUM status agar sesuai dengan logika di Controller Admin ('approved' bukan 'success')
        DB::statement("ALTER TABLE withdrawals MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'paid') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropColumn(['account_number', 'account_name', 'requested_at']);
            $table->renameColumn('amount', 'jumlah');
            $table->renameColumn('bank_name', 'bank_tujuan');
        });
    }
};
