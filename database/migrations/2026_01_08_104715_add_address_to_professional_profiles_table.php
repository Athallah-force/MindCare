<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_add_address_to_professional_profiles_table.php
    public function up(): void
   {
    Schema::table('professional_profiles', function (Blueprint $table) {
        $table->string('provinsi')->nullable()->after('harga_sesi');
        $table->string('kota')->nullable()->after('provinsi'); // kota/kabupaten
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professional_profiles', function (Blueprint $table) {
            //
        });
    }
};
