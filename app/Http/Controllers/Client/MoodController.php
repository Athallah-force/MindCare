<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MoodTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MoodController extends Controller
{
    public function index()
    {
        // Menampilkan riwayat mood (jika diperlukan halaman terpisah)
        $moods = MoodTracker::where('client_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('client.moods.index', compact('moods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood_score' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string|max:255',
        ]);

        // Cek apakah user sudah input mood hari ini untuk mencegah duplikasi
        $exists = MoodTracker::where('client_id', Auth::id())
            ->whereDate('tanggal', now())
            ->exists();

        if ($exists) {
            return back()->withErrors(['mood' => 'Anda sudah mengisi mood tracker hari ini.']);
        }

        MoodTracker::create([
            'client_id' => Auth::id(),
            'mood_score' => $request->mood_score,
            'catatan' => $request->catatan,
            'tanggal' => now(),
        ]);

        return back()->with('success', 'Mood hari ini berhasil dicatat!');
    }
}