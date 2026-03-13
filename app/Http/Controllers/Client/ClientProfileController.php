<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        // Load existing profile or null if not exists
        $profile = $user->clientProfile;
        $provinces = Province::orderBy('name')->get();
        
        return view('client.profile.edit', compact('user', 'profile', 'provinces'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:male,female,other'],
            'provinsi' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        $user->clientProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap' => $request->nama_lengkap,
                'tgl_lahir' => $request->tgl_lahir,
                'no_hp' => $request->no_hp,
                'gender' => $request->gender,
                'provinsi' => $request->provinsi,
                'kota' => $request->kota,
            ]
        );

        return redirect()->route('client.profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}