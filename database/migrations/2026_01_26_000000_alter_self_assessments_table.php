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
        Schema::table('self_assessments', function (Blueprint $table) {
            // Rename columns to match the model and controller
            $table->renameColumn('client_id', 'user_id');
            $table->renameColumn('tipe_tes', 'title');
            $table->renameColumn('skor', 'score');
            $table->renameColumn('kesimpulan', 'result');

            // Add missing columns
            $table->text('recommendation')->nullable();
            $table->timestamp('taken_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('self_assessments', function (Blueprint $table) {
            // Reverse the changes
            $table->renameColumn('user_id', 'client_id');
            $table->renameColumn('title', 'tipe_tes');
            $table->renameColumn('score', 'skor');
            $table->renameColumn('result', 'kesimpulan');

            // Drop added columns
            $table->dropColumn(['recommendation', 'taken_at']);
        });
    }
};
