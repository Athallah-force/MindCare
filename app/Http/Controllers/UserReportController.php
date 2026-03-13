<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function store(Request $request, Appointment $appointment)
    {
        $reporterId = Auth::id();
        
        // Tentukan siapa yang dilaporkan (Lawan bicara dalam appointment)
        $reportedId = null;
        if ($reporterId === $appointment->client_id) {
            $reportedId = $appointment->professional_id;
        } elseif ($reporterId === $appointment->professional_id) {
            $reportedId = $appointment->client_id;
        } else {
            abort(403, 'Anda tidak memiliki akses untuk melaporkan janji temu ini.');
        }

        $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        UserReport::create([
            'appointment_id' => $appointment->id,
            'reporter_id' => $reporterId,
            'reported_user_id' => $reportedId,
            'reason' => $request->reason,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Laporan Anda telah dikirim dan akan ditinjau oleh tim kami.');
    }
}