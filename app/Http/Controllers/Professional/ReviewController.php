<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Notifications\ReviewRepliedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Menampilkan daftar ulasan yang diterima oleh profesional.
     */
    public function index()
    {
        $reviews = Auth::user()->reviewsReceived()
            ->with('client')
            ->latest()
            ->paginate(10);

        return view('professional.reviews.index', compact('reviews'));
    }

    /**
     * Menyimpan balasan dari profesional.
     */
    public function reply(Request $request, Review $review)
    {
        // Pastikan profesional hanya membalas review untuknya
        $this->authorize('replyAsProfessional', $review);

        $request->validate([
            'professional_reply' => 'required|string|max:1000',
        ]);

        $review->update([
            'professional_reply' => $request->professional_reply,
            'professional_replied_at' => now(),
        ]);

        // Kirim notifikasi ke client
        $review->client->notify(new ReviewRepliedNotification($review, 'professional'));

        return back()->with('status', 'Balasan Anda berhasil dikirim.');
    }
}