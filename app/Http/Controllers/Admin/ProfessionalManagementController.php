<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfessionalManagementController extends Controller
{
    public function index()
    {
        $professionals = User::where('role', 'profesional')
            ->with('professionalProfile')
            ->withCount('appointmentsAsProfessional')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate stats
        $totalProfessionals = User::where('role', 'profesional')->count();
        $verifiedProfessionals = User::where('role', 'profesional')
            ->whereHas('professionalProfile', function($query) {
                $query->where('is_verified', true);
            })->count();
        $pendingProfessionals = User::where('role', 'profesional')
            ->whereHas('professionalProfile', function($query) {
                $query->where('is_verified', false);
            })->count();
        $bannedProfessionals = User::where('role', 'profesional')
            ->where('is_banned', true)
            ->count();

        return view('admin.professionals_list.index', compact(
            'professionals',
            'totalProfessionals',
            'verifiedProfessionals',
            'pendingProfessionals',
            'bannedProfessionals'
        ));
    }

    public function create()
    {
        $specializations = Specialization::all();
        return view('admin.professionals_list.create', compact('specializations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_str' => ['required', 'string', 'max:255'],
            'no_sipp' => ['required', 'string', 'max:255'],
            'harga_sesi' => ['required', 'numeric', 'min:0'],
            'specializations' => ['required', 'array'],
            'specializations.*' => ['exists:specializations,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'profesional',
        ]);

        $profile = $user->professionalProfile()->create([
            'no_str' => $request->no_str,
            'no_sipp' => $request->no_sipp,
            'harga_sesi' => $request->harga_sesi,
            'is_verified' => $request->has('is_verified'),
        ]);

        if ($request->has('specializations')) {
            $profile->specializations()->attach($request->specializations);
        }

        return redirect()->route('admin.professionals_list.index')->with('status', 'Profesional berhasil ditambahkan.');
    }

    public function edit(User $professional)
    {
        // Pastikan load relasi profile
        $professional->load('professionalProfile');
        return view('admin.professionals_list.edit', compact('professional'));
    }

    public function update(Request $request, User $professional)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($professional->id)],
            'no_str' => ['required', 'string', 'max:255'],
            'no_sipp' => ['required', 'string', 'max:255'],
            'harga_sesi' => ['required', 'numeric', 'min:0'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        // Update User Data
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['string', 'min:8', 'confirmed'],
            ]);
            $userData['password'] = Hash::make($request->password);
        }

        $professional->update($userData);

        // Update Profile Data
        $profileData = [
            'no_str' => $request->no_str,
            'no_sipp' => $request->no_sipp,
            'harga_sesi' => $request->harga_sesi,
            'is_verified' => $request->has('is_verified'),
        ];

        if ($request->hasFile('profile_photo')) {
            if ($professional->professionalProfile && $professional->professionalProfile->profile_photo) {
                Storage::disk('public')->delete($professional->professionalProfile->profile_photo);
            }
            $profileData['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $professional->professionalProfile()->updateOrCreate(
            ['user_id' => $professional->id],
            $profileData
        );

        return redirect()->route('admin.professionals_list.index')->with('status', 'Data profesional berhasil diperbarui.');
    }

    public function destroy(User $professional)
    {
        if ($professional->role !== 'profesional') {
            return back()->withErrors('Hanya akun profesional yang dapat dihapus di sini.');
        }

        $professional->delete();

        return redirect()->route('admin.professionals_list.index')->with('status', 'Profesional berhasil dihapus.');
    }
}