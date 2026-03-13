<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use App\Notifications\LoginNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        $role = strtolower(trim($user->role ?? ''));

        // Validate role - only allow valid roles
        if (!in_array($role, ['admin', 'profesional', 'user'])) {
            Auth::guard('web')->logout();
            return redirect('/')->withErrors(['role' => 'Role tidak valid atau tidak dikenali.']);
        }

        // Kirim notifikasi login via email
        $user->notify(new LoginNotification());

        // Redirect directly to role-specific dashboard
        if ($role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($role === 'profesional') {
            return redirect()->intended(route('professional.dashboard', absolute: false));
        } elseif ($role === 'user') {
            return redirect()->intended(route('client.dashboard', absolute: false));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
