<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\ProfessionalProfile;
use App\Models\ClientProfile;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun Admin default untuk login
        User::create([
            'name' => 'Admin MindCare',
            'email' => 'admin@mindcare.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Membuat akun Profesional (Psikolog)
        $pro = User::create([
            'name' => 'Dr. Sarah Psikolog',
            'email' => 'dokter@mindcare.com',
            'role' => 'profesional',
            'password' => Hash::make('password'),
        ]);

        ProfessionalProfile::create([
            'user_id' => $pro->id,
            'no_str' => '1234567890',
            'no_sipp' => 'SIP-2024-001',
            'harga_sesi' => 150000,
            'is_active' => true,
            'is_verified' => true,
        ]);

        // Membuat akun Client (User biasa)
        $client = User::create([
            'name' => 'Budi Pengguna',
            'email' => 'user@mindcare.com',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);

        ClientProfile::create([
            'user_id' => $client->id,
            'nama_lengkap' => 'Budi Santoso',
            'saldo_dompet' => 500000,
        ]);
    }
}
