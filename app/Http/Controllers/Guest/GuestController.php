<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        // 1. Quote of the Day (Sama seperti di Client Dashboard)
        $quotes = [
            ["text" => "Kesehatan mental bukanlah tujuan, melainkan sebuah proses.", "author" => "Noam Shpancer"],
            ["text" => "Anda tidak harus mengendalikan pikiran Anda. Anda hanya harus berhenti membiarkan mereka mengendalikan Anda.", "author" => "Dan Millman"],
            ["text" => "Satu-satunya perjalanan yang mustahil adalah perjalanan yang tidak pernah Anda mulai.", "author" => "Tony Robbins"],
            ["text" => "Merawat diri sendiri adalah bagaimana Anda mengambil kembali kekuatan Anda.", "author" => "Lalah Delia"],
            ["text" => "Tidak apa-apa untuk tidak merasa baik-baik saja. Tidak apa-apa untuk beristirahat.", "author" => "Anonim"],
            ["text" => "Kebahagiaan dapat ditemukan bahkan di masa-masa tergelap, jika seseorang ingat untuk menyalakan lampu.", "author" => "Albus Dumbledore"],
        ];
        
        $quote = $quotes[Carbon::now()->dayOfYear % count($quotes)];

        // 2. Preview Top Professionals (Read-only)
        // Mengambil 4 profesional dengan rating tertinggi untuk ditampilkan di halaman depan
        $topProfessionals = User::where('role', 'profesional')
            ->whereHas('professionalProfile', function ($q) {
                $q->where('is_active', true)->where('is_verified', true);
            })
            ->withAvg('reviewsReceived', 'rating')
            ->withCount('reviewsReceived')
            ->with('professionalProfile.specializations')
            ->orderByDesc('reviews_received_avg_rating')
            ->take(4)
            ->get();

        // 3. Testimonials (Contoh Data)
        // Di aplikasi nyata, data ini akan diambil dari database.
        $testimonials = [
            [
                'name' => 'Sarah L.',
                'role' => 'Pengguna Aplikasi',
                'avatar' => 'https://i.pravatar.cc/150?img=1', // Placeholder avatar
                'text' => 'MindCare benar-benar mengubah cara saya memandang kesehatan mental. Konselornya sangat suportif dan platformnya mudah digunakan. Saya merasa jauh lebih baik sekarang.'
            ],
            [
                'name' => 'Linda S.',
                'role' => 'Mahasiswa',
                'avatar' => 'https://i.pravatar.cc/150?img=32', // Placeholder avatar
                'text' => 'Sebagai mahasiswa, tekanan akademis seringkali membuat stres. Fitur mood tracker dan tes mandiri sangat membantu saya untuk tetap sadar akan kondisi mental saya. Sangat direkomendasikan!'
            ],
            [
                'name' => 'Rina K.',
                'role' => 'Ibu Rumah Tangga',
                'avatar' => 'https://i.pravatar.cc/150?img=5', // Placeholder avatar
                'text' => 'Awalnya ragu untuk konseling online, tapi MindCare membuat prosesnya sangat aman dan nyaman. Saya bisa berbicara tentang apa saja tanpa rasa takut dihakimi.'
            ]
        ];

        return view('guest.dashboard', compact('quote', 'topProfessionals', 'testimonials'));
    }

    public function about()
    {
        return view('guest.about');
    }
}