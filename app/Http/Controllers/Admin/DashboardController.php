<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ProfessionalProfile;
use App\Models\Setting;
use App\Models\Specialization;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Dasar
        $totalPatients = User::where('role', 'user')->count();
        $totalProfessionals = User::where('role', 'profesional')->count();
        $pendingVerifications = ProfessionalProfile::where('is_verified', false)->count();
        $totalAppointments = Appointment::count();
        $totalSpecializations = Specialization::count();

        // --- Analitik Baru ---

        // 1. Total Pendapatan Platform
        // Menghitung estimasi pendapatan berdasarkan komisi dari sesi yang 'completed'
        $commissionPercentage = Setting::where('key', 'commission_percentage')->value('value') ?? 0;
        
        $completedAppointments = Appointment::where('status', 'completed')
            ->with('professional.professionalProfile')
            ->get();
            
        $totalPlatformRevenue = 0;
        foreach ($completedAppointments as $appt) {
            if ($appt->professional && $appt->professional->professionalProfile) {
                $price = $appt->professional->professionalProfile->harga_sesi ?? 0;
                $totalPlatformRevenue += $price * ($commissionPercentage / 100);
            }
        }

        // 2. Profesional Paling Aktif (Berdasarkan jumlah sesi selesai)
        $mostActiveProfessional = Appointment::where('status', 'completed')
            ->select('professional_id', DB::raw('count(*) as total_sessions'))
            ->groupBy('professional_id')
            ->orderByDesc('total_sessions')
            ->with('professional')
            ->first();

        // 3. Statistik Rating Profesional (Top 10 Rating Tertinggi)
        $topRatedProfessionals = User::where('role', 'profesional')
            ->withAvg('reviewsReceived', 'rating')
            ->withCount('reviewsReceived')
            ->orderByDesc('reviews_received_avg_rating')
            ->take(10)
            ->get();

        // 4. Total Permintaan Penarikan Dana
        $totalWithdrawalRequests = Withdrawal::where('status', 'pending')->count();

        // 5. Statistik Gender Client
        $clientGenderStats = User::where('role', 'user')
            ->join('client_profiles', 'users.id', '=', 'client_profiles.user_id')
            ->select('client_profiles.gender', DB::raw('count(*) as count'))
            ->whereNotNull('client_profiles.gender')
            ->groupBy('client_profiles.gender')
            ->get()
            ->pluck('count', 'gender')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalProfessionals',
            'pendingVerifications',
            'totalAppointments',
            'totalSpecializations',
            'totalPlatformRevenue',
            'mostActiveProfessional',
            'topRatedProfessionals',
            'totalWithdrawalRequests',
            'clientGenderStats'
        ));
    }
}