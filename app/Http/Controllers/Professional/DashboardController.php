<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $professional = Auth::user();

        // --- Data untuk Stats Grid ---
        $upcomingAppointments = Appointment::where('professional_id', $professional->id)
            ->where('status', 'confirmed')
            ->where('date', '>=', Carbon::today())
            ->count();

        $pendingRequests = Appointment::where('professional_id', $professional->id)
            ->where('status', 'pending')
            ->count();

        $currentMonthIncome = Appointment::where('professional_id', $professional->id)
            ->where('status', 'completed')
            ->whereYear('updated_at', Carbon::now()->year)
            ->whereMonth('updated_at', Carbon::now()->month)
            ->sum(DB::raw('amount - admin_fee'));

        // --- Data untuk Grafik Pasien ---
        $patientsPerMonth = Appointment::where('professional_id', $professional->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereYear('date', Carbon::now()->year)
            ->select(DB::raw('MONTH(date) as month'), DB::raw('COUNT(DISTINCT client_id) as count'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->all();

        $chartData = array_map(fn($month) => $patientsPerMonth[$month] ?? 0, range(1, 12));

        // --- Data untuk Modal Peringatan ---
        $warnings = $professional->unreadNotifications()
            ->where('type', 'App\Notifications\AdminWarningNotification')
            ->get();

        return view('professional.dashboard', compact('upcomingAppointments', 'pendingRequests', 'currentMonthIncome', 'chartData', 'warnings'));
    }
}