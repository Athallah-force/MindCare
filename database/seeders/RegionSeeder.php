<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Dummy Provinsi dan Kota (Sampel)
        $data = [
            'DKI Jakarta' => [
                'Jakarta Pusat', 'Jakarta Utara', 'Jakarta Barat', 'Jakarta Selatan', 'Jakarta Timur', 'Kepulauan Seribu'
            ],
            'Jawa Barat' => [
                'Bandung', 'Bekasi', 'Bogor', 'Cimahi', 'Depok', 'Sukabumi', 'Tasikmalaya', 'Banjar', 'Cirebon', 'Karawang'
            ],
            'Jawa Tengah' => [
                'Semarang', 'Surakarta', 'Magelang', 'Pekalongan', 'Salatiga', 'Tegal', 'Banyumas', 'Cilacap'
            ],
            'Jawa Timur' => [
                'Surabaya', 'Malang', 'Madiun', 'Kediri', 'Mojokerto', 'Pasuruan', 'Probolinggo', 'Batu', 'Blitar', 'Banyuwangi'
            ],
            'Banten' => [
                'Serang', 'Cilegon', 'Tangerang', 'Tangerang Selatan', 'Pandeglang', 'Lebak'
            ],
            'DI Yogyakarta' => [
                'Yogyakarta', 'Sleman', 'Bantul', 'Gunung Kidul', 'Kulon Progo'
            ],
            'Bali' => [
                'Denpasar', 'Badung', 'Gianyar', 'Tabanan', 'Buleleng'
            ],
            'Nusa Tenggara Barat' => [
                'Mataram', 'Dompu', 'Sumbawa', 'Lombok', 'Bima'
            ],
            'Nusa Tenggara Timur' => [
                'Kupang', 'Timor Tengah', 'Sumba Barat', 'Sumba Timur', 'Sanggau'
            ],
            'Aceh' => [
                'Banda Aceh', 'Lhokseumawe', 'Langsa', 'Meulaboh'
            ],
            'Sumatera Utara' => [
                'Medan', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi', 'Tanjungbalai'
            ],
            'Sumatera Barat' => [
                'Padang', 'Bukittinggi', 'Padangpanjang', 'Pariaman', 'Solok'
            ],
            'Riau' => [
                'Pekanbaru', 'Dumai', 'Tembilahan', 'Bagansiapiapi'
            ],
            'Kepulauan Riau' => [
                'Tanjung Pinang', 'Batam', 'Bintan'
            ],
            'Jambi' => [
                'Jambi', 'Sungai Penuh', 'Batanghari'
            ],
            'Sumatera Selatan' => [
                'Palembang', 'Prabumulih', 'Pagar Alam', 'Lubuklinggau'
            ],
            'Lampung' => [
                'Bandar Lampung', 'Metro', 'Kalianda', 'Pringsewu'
            ],
            'Kepulauan Bangka Belitung' => [
                'Pangkal Pinang', 'Bangka', 'Belitung'
            ],
            'Bengkulu' => [
                'Bengkulu', 'Curup', 'Manna', 'Rebana'
            ],  
            'Kalimantan Barat' => [
                'Pontianak', 'Singkawang', 'Sambas', 'Ketapang'
            ],
            'Kalimantan Tengah' => [
                'Palangka Raya', 'Sampit', 'Pangkalan Bun'
            ],
            'Kalimantan Selatan' => [
                'Banjarmasin', 'Banjarbaru', 'Martapura', 'Barabai'
            ],
            'Kalimantan Timur' => [
                'Samarinda', 'Balikpapan', 'Bontang', 'Tarakan'
            ],
            'Kalimantan Utara' => [
                'Tanjung Selor', 'Bulungan'
            ],
            'Sulawesi Utara' => [
                'Manado', 'Tomohon', 'Bitung', 'Kotamobagu'
            ],
            'Sulawesi Tengah' => [
                'Palu', 'Donggala', 'Banggai'
            ],
            'Sulawesi Selatan' => [
                'Makassar', 'Parepare', 'Palopo', 'Gowa'
            ],
            'Sulawesi Tenggara' => [
                'Kendari', 'Baubau', 'Kolaka'
            ],
            'Gorontalo' => [
                'Gorontalo', 'Boalemo', 'Pohuwato'
            ],
            'Manado' => [
                'Manado', 'Tomohon', 'Bitung', 'Kotamobagu'
            ],
            'Sulawesi Barat' => [
                'Mamuju', 'Majene', 'Polewali'
            ],
            'Maluku' => [
                'Ambon', 'Ternate', 'Tual'
            ],
            'Maluku Utara' => [
                'Halmahera Utara', 'Tidore Kepulauan'
            ],
            'Papua' => [
                'Jayapura', 'Merauke', 'Nabire'
            ],
            'Papua Barat' => [
                'Manokwari', 'Sorong', 'Sorong Selatan'
            ],

        ];

        foreach ($data as $province => $cities) {
            $provinceId = DB::table('provinces')->insertGetId([
                'name' => $province,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cities as $city) {
                DB::table('cities')->insert([
                    'province_id' => $provinceId,
                    'name' => $city,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}