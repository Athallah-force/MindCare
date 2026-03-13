<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ProfessionalProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Notifications\WelcomeNotification;

class ProfessionalRegisteredUserController extends Controller
{
    /**
     * Display the registration view for professionals.
     */
    public function create(): View
    {
        return view('auth.register-professional');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_str' => ['required', 'string', 'max:255'],
            'no_sipp' => ['required', 'string', 'max:255'],
            'harga_sesi' => ['required', 'numeric', 'min:0'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'profesional',
        ]);

        ProfessionalProfile::create([
            'user_id' => $user->id,
            'no_str' => $request->no_str,
            'no_sipp' => $request->no_sipp,
            'harga_sesi' => $request->harga_sesi,
        ]);

        // Kirim notifikasi selamat datang via email
        $user->notifyNow(new WelcomeNotification());

        // Trigger registered event

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('professional.dashboard', absolute: false));
    }
}