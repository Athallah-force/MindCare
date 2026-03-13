<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Notifications\ReviewRepliedNotification;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Menampilkan daftar semua ulasan.
     */
    public function index()
    {
        $reviews = Review::with(['client', 'professional', 'appointment'])
            ->latest()
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Menghapus ulasan yang tidak pantas.
     */
    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    /**
     * Menyimpan balasan admin untuk ulasan.
     */
    public function reply(Request $request, Review $review)
    {
        $this->authorize('replyAsAdmin', $review);
        $request->validate(['admin_reply' => 'required|string|max:1000']);

        $review->update(['admin_reply' => $request->admin_reply]);

        // Kirim notifikasi ke client
        $review->client->notify(new ReviewRepliedNotification($review, 'admin'));

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}