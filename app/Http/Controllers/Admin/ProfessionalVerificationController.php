<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessionalVerificationController extends Controller
{
    /**
     * Display a listing of the professionals for verification.
     */
    public function index(): View
    {
        $professionals = User::where('role', 'profesional')
            ->with('professionalProfile')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.professionals.index', compact('professionals'));
    }

    /**
     * Verify a professional's account.
     */
    public function verify(User $professional): RedirectResponse
    {
        if ($professional->role === 'profesional' && $professional->professionalProfile) {
            $professional->professionalProfile->update(['is_verified' => true]);
            return redirect()->route('admin.professionals.index')->with('status', 'Profesional berhasil diverifikasi.');
        }
        return back()->withErrors('Gagal memverifikasi. User bukan seorang profesional.');
    }

    /**
     * Reject (delete) a professional's registration.
     */
    public function destroy(User $professional): RedirectResponse
    {
        if ($professional->role === 'profesional') {
            $professional->delete(); // Profile akan terhapus otomatis karena cascade on delete
            return redirect()->route('admin.professionals.index')->with('status', 'Pendaftaran profesional berhasil ditolak (dihapus).');
        }
        return back()->withErrors('Gagal menolak. User bukan seorang profesional.');
    }
}
