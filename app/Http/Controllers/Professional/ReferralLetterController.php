<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ReferralLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\ReferralLetterNotification;

class ReferralLetterController extends Controller
{
    public function index()
    {
        $referrals = ReferralLetter::where('professional_id', Auth::id())
            ->with('client')
            ->latest()
            ->paginate(10);
            
        return view('professional.referrals.index', compact('referrals'));
    }

    public function create(Appointment $appointment)
    {
        // Pastikan appointment milik profesional ini
        if ($appointment->professional_id !== Auth::id()) {
            abort(403);
        }

        return view('professional.referrals.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        if ($appointment->professional_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'destination_facility' => 'required|string|max:255',
            'destination_doctor' => 'nullable|string|max:255',
            'diagnosis' => 'required|string',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $referral = ReferralLetter::create([
            'professional_id' => Auth::id(),
            'client_id' => $appointment->client_id,
            'appointment_id' => $appointment->id,
            'destination_facility' => $request->destination_facility,
            'destination_doctor' => $request->destination_doctor,
            'diagnosis' => $request->diagnosis,
            'reason' => $request->reason,
            'notes' => $request->notes,
        ]);

        // Kirim notifikasi ke client
        if ($referral->client) {
            $referral->client->notify(new ReferralLetterNotification($referral));
        }

        return redirect()->route('professional.appointments.index')->with('success', 'Surat rujukan berhasil dibuat dan dikirim ke client.');
    }

    public function show(ReferralLetter $referralLetter)
    {
        if ($referralLetter->professional_id !== Auth::id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('professional.referrals.download', compact('referralLetter'));
        return $pdf->stream('Surat-Rujukan-' . $referralLetter->client->name . '.pdf');
    }
}