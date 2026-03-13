<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\ProfessionalProfile;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfessionalProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        // Load existing profile or null if not exists
        $profile = $user->professionalProfile;
        $specializations = Specialization::all();
        $provinces = Province::orderBy('name')->get();
        
        return view('professional.profile.edit', compact('user', 'profile', 'specializations', 'provinces'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_str' => ['required', 'string', 'max:255'],
            'no_sipp' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other'],
            'harga_sesi' => ['required', 'numeric', 'min:0'],
            'bio' => ['nullable', 'string'],
            'specializations' => ['array'],
            'specializations.*' => ['exists:specializations,id'],
            'provinsi' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:255'],
            'tempat_praktek' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Max 2MB
            'dokumen_str' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // Max 5MB
            'dokumen_sipp' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // Max 5MB
        ]);

        $user = Auth::user();

        // Update User Name
        $user->update(['name' => $request->name]);

        // Prepare data
        $data = [
            'no_str' => $request->no_str,
            'no_sipp' => $request->no_sipp,
            'gender' => $request->gender,
            'harga_sesi' => $request->harga_sesi,
            'bio' => $request->bio,
            'is_active' => $request->has('is_active'),
            'provinsi' => $request->provinsi,
            'kota' => $request->kota,
            'tempat_praktek' => $request->tempat_praktek,
        ];

        // Handle Profile Photo Upload
        if ($request->hasFile('profile_photo')) {
            if ($user->professionalProfile && $user->professionalProfile->profile_photo) {
                Storage::disk('public')->delete($user->professionalProfile->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Handle File Upload
        if ($request->hasFile('dokumen_str')) {
            if ($user->professionalProfile && $user->professionalProfile->dokumen_str) {
                Storage::disk('public')->delete($user->professionalProfile->dokumen_str);
            }
            $data['dokumen_str'] = $request->file('dokumen_str')->store('documents/str', 'public');
        }

        if ($request->hasFile('dokumen_sipp')) {
            if ($user->professionalProfile && $user->professionalProfile->dokumen_sipp) {
                Storage::disk('public')->delete($user->professionalProfile->dokumen_sipp);
            }
            $data['dokumen_sipp'] = $request->file('dokumen_sipp')->store('documents/sipp', 'public');
        }

        // Update Professional Profile
        $profile = $user->professionalProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        // Sync Specializations
        if ($request->has('specializations')) {
            $profile->specializations()->sync($request->specializations);
        }

        return redirect()->route('professional.profile.edit')->with('status', 'Profil profesional berhasil diperbarui.');
    }

    public function showDocument($id, $type)
    {
        $profile = ProfessionalProfile::findOrFail($id);
        
        // Validasi akses: Hanya pemilik profil atau admin yang boleh melihat dokumen
        if (Auth::id() !== $profile->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access to this document.');
        }

        $filePath = null;
        if ($type === 'str') {
            $filePath = $profile->dokumen_str;
        } elseif ($type === 'sipp') {
            $filePath = $profile->dokumen_sipp;
        }

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404);
        }

        return Storage::disk('public')->response($filePath);
    }
}