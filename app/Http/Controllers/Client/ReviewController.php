<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create(Appointment $appointment)
    {
        // Validasi: Hanya client pemilik janji temu yang boleh akses
        $this->authorize('createReview', $appointment);

        // Validasi: Status harus completed
        if ($appointment->status !== 'completed') {
            return redirect()->route('client.appointments.index')
                ->withErrors('Ulasan hanya dapat diberikan untuk konsultasi yang sudah selesai.');
        }

        // Validasi: Cek apakah sudah pernah direview
        if ($appointment->review) {
            return redirect()->route('client.appointments.show', $appointment)
                ->withErrors('Anda sudah memberikan ulasan untuk sesi ini.');
        }

        return view('client.reviews.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $this->authorize('createReview', $appointment);

        if ($appointment->status !== 'completed' || $appointment->review) {
            return redirect()->route('client.appointments.show', $appointment);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean',
        ]);

        Review::create([
            'appointment_id' => $appointment->id,
            'client_id' => Auth::id(),
            'professional_id' => $appointment->professional_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return redirect()->route('client.appointments.show', $appointment)
            ->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}