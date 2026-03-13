<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AdminWarningNotification;
use Illuminate\Http\Request;

class UserSanctionController extends Controller
{
    /**
     * Memblokir pengguna (Client/Profesional).
     */
    public function ban(User $user)
    {
        // Proteksi: Admin tidak bisa memblokir sesama admin
        if ($user->role === 'admin') {
            return back()->with('error', 'Anda tidak dapat memblokir sesama Administrator.');
        }

        // Menggunakan forceFill untuk bypass fillable jika model User belum diupdate
        $user->forceFill(['is_banned' => true])->save();

        return back()->with('success', "Pengguna {$user->name} berhasil diblokir.");
    }

    /**
     * Membuka blokir pengguna.
     */
    public function unban(User $user)
    {
        $user->forceFill(['is_banned' => false])->save();

        return back()->with('success', "Blokir pengguna {$user->name} berhasil dibuka.");
    }

    /**
     * Mengirim pesan teguran.
     */
    public function sendWarning(Request $request, User $user)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user->notify(new AdminWarningNotification($request->message));
        return back()->with('success', 'Pesan teguran berhasil dikirim ke pengguna.');
    }

    /**
     * Menampilkan riwayat teguran pengguna.
     */
    public function history(User $user)
    {
        $warnings = $user->notifications()
            ->where('type', AdminWarningNotification::class)
            ->latest()
            ->paginate(10);

        return view('admin.users.warnings', compact('user', 'warnings'));
    }
}
