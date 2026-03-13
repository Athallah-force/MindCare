<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Http\Request;

class PsychologistController extends Controller
{
    /**
     * Display a listing of psychologists.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'profesional')
            ->whereHas('professionalProfile', function ($q) {
                $q->where('is_active', true)
                  ->where('is_verified', true);
            })
            ->withAvg('reviewsReceived', 'rating')
            ->withCount('reviewsReceived')
            ->with(['professionalProfile.specializations', 'schedules' => function($q) {
                $q->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                  ->orderBy('jam_mulai');
            }]);

        // Filter by specialization if provided
        if ($request->has('specialization') && $request->specialization) {
            $query->whereHas('professionalProfile.specializations', function ($q) use ($request) {
                $q->where('specializations.id', $request->specialization);
            });
        }

        // Search by name if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $psychologists = $query->paginate(12);

        $specializations = Specialization::all();

        return view('client.psychologists.index', compact('psychologists', 'specializations'));
    }

    /**
     * Display the specified psychologist.
     */
    public function show(User $psychologist)
    {
        // Ensure the user is a professional
        if ($psychologist->role !== 'profesional') {
            abort(404);
        }

        $psychologist->load([
            'professionalProfile.specializations',
            'schedules' => function ($query) {
                $query->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
                      ->orderBy('jam_mulai');
            }
        ]);

        // Memuat rata-rata rating dan jumlah ulasan
        $psychologist->loadAvg('reviewsReceived', 'rating');
        $psychologist->loadCount('reviewsReceived');

        // Memuat daftar ulasan terbaru (paginasi)
        $reviews = $psychologist->reviewsReceived()
            ->with('client')
            ->latest()
            ->paginate(5);

        return view('client.psychologists.show', compact('psychologist', 'reviews'));
    }

    /**
     * Search psychologists via AJAX.
     */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
        ]);

        $psychologists = User::where('role', 'profesional')
            ->where('name', 'like', '%' . $request->query . '%')
            ->with('professionalProfile')
            ->limit(10)
            ->get();

        return response()->json($psychologists);
    }

    /**
     * Get psychologists by specialization via AJAX.    
     */
    public function filterBySpecialization(Request $request)
    {
        $request->validate([
            'specialization_id' => 'required|exists:specializations,id',
        ]);

        $psychologists = User::where('role', 'profesional')
            ->whereHas('professionalProfile.specializations', function ($q) use ($request) {
                $q->where('specializations.id', $request->specialization_id);
            })
            ->with('professionalProfile')
            ->limit(10)
            ->get();

        return response()->json($psychologists);
    }
}

?>