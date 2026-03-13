<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MoodTracker;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Sapaan Berdasarkan Waktu
        $hour = Carbon::now()->hour;
        if ($hour < 12) {
            $greeting = 'Selamat Pagi';
        } elseif ($hour < 15) {
            $greeting = 'Selamat Siang';
        } elseif ($hour < 18) {
            $greeting = 'Selamat Sore';
        } else {
            $greeting = 'Selamat Malam';
        }

        // 2. Saldo Dompet
        $walletBalance = $user->clientProfile->saldo_dompet ?? 0;

        // 3. Janji Temu Mendatang (3 Terdekat)
        $upcomingAppointments = Appointment::where('client_id', $user->id)
            ->where('status', 'confirmed')
            ->whereDate('date', '>=', now())
            ->with(['professional.professionalProfile', 'schedule'])
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->take(3)
            ->get();

        // 4. Mood Tracker & Streak
        $todayMood = MoodTracker::where('client_id', $user->id)
            ->whereDate('tanggal', now())
            ->first();

        $moodHistory = MoodTracker::where('client_id', $user->id)
            ->whereDate('tanggal', '>=', now()->subDays(6))
            ->orderBy('tanggal', 'asc')
            ->get();

        // Hitung Streak (Hari berturut-turut)
        $streak = 0;
        $checkDate = now()->subDay(); // Mulai cek dari kemarin
        // Jika hari ini sudah isi, start streak dari 1, jika belum 0 (tapi nanti ditambah loop)
        if ($todayMood) {
            $streak++;
        }
        
        while (true) {
            $hasEntry = MoodTracker::where('client_id', $user->id)
                ->whereDate('tanggal', $checkDate->toDateString())
                ->exists();
            
            if ($hasEntry) {
                $streak++;
                $checkDate->subDay();
            } else {
                break;
            }
        }

        // 5. Rekomendasi Psikolog (Top Rated)
        $suggestedProfessionals = User::where('role', 'profesional')
            ->whereHas('professionalProfile', function ($q) {
                $q->where('is_active', true)->where('is_verified', true);
            })
            ->withAvg('reviewsReceived', 'rating')
            ->withCount('reviewsReceived')
            ->with('professionalProfile')
            ->orderByDesc('reviews_received_avg_rating')
            ->take(4)
            ->get();

        // 6. Notifikasi Teguran
        $warnings = $user->unreadNotifications()
            ->where('type', 'App\Notifications\AdminWarningNotification')
            ->get();

        // 7. Quote of the Day
        $quotes = [
            ["text" => "Kesehatan mental bukanlah tujuan, melainkan sebuah proses.", "author" => "Noam Shpancer"],
            ["text" => "Anda tidak harus mengendalikan pikiran Anda. Anda hanya harus berhenti membiarkan mereka mengendalikan Anda.", "author" => "Dan Millman"],
            ["text" => "Satu-satunya perjalanan yang mustahil adalah perjalanan yang tidak pernah Anda mulai.", "author" => "Tony Robbins"],
            ["text" => "Merawat diri sendiri adalah bagaimana Anda mengambil kembali kekuatan Anda.", "author" => "Lalah Delia"],
            ["text" => "Tidak apa-apa untuk tidak merasa baik-baik saja. Tidak apa-apa untuk beristirahat.", "author" => "Anonim"],
            ["text" => "Kebahagiaan dapat ditemukan bahkan di masa-masa tergelap, jika seseorang ingat untuk menyalakan lampu.", "author" => "Albus Dumbledore"],
        ];
        
        $quote = $quotes[Carbon::now()->dayOfYear % count($quotes)];

        return view('client.dashboard', compact('greeting', 'walletBalance', 'upcomingAppointments', 'todayMood', 'moodHistory', 'streak', 'suggestedProfessionals', 'warnings', 'quote'));
    }
}