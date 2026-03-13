<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Auth::user()->schedules()
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('professional.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('professional.schedules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => ['in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        foreach ($request->hari as $h) {
            Auth::user()->schedules()->create([
                'hari' => $h,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'is_booked' => false,
            ]);
        }

        return redirect()->route('professional.schedules.index')->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        if ($schedule->professional_id !== Auth::id()) {
            abort(403);
        }
        return view('professional.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        if ($schedule->professional_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'is_booked' => ['boolean'],
        ]);

        $schedule->update([
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'is_booked' => $request->has('is_booked'),
        ]);

        return redirect()->route('professional.schedules.index')->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->professional_id !== Auth::id()) {
            abort(403);
        }

        $schedule->delete();

        return redirect()->route('professional.schedules.index')->with('status', 'Jadwal berhasil dihapus.');
    }
}