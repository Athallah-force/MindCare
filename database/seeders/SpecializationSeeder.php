<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('specializations')->insert([
            ['nama_spesialisasi' => 'Klinis Anak dan Remaja'],
            ['nama_spesialisasi' => 'Klinis Dewasa'],
            ['nama_spesialisasi' => 'Klinis'],
            ['nama_spesialisasi' => 'Industri dan Organisasi'],
            ['nama_spesialisasi' => 'Pendidikan dan Perkembangan Anak'],
            ['nama_spesialisasi' => 'Psikiatri Anak dan Remaja'],
            ['nama_spesialisasi' => 'Psikiatri Dewasa'],
        ]);
    }
}
