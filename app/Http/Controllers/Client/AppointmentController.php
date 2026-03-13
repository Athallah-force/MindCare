<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\User;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\PaymentSuccessNotification;
use App\Models\SelfAssessment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $appointments = Appointment::where('client_id', $user->id)
            ->with(['professional.professionalProfile', 'schedule'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->paginate(10);

        return view('client.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $selectedProfessionalId = $request->query('professional_id');
        $selectedScheduleId = $request->query('schedule_id');
        $selectedConsultationType = $request->query('consultation_type');
        $selectedDate = $request->query('date');
        $selectedTime = $request->input('time');

        $selectedProfessional = null;
        $selectedSchedule = null;

        if ($selectedProfessionalId) {
            $selectedProfessional = User::where('role', 'profesional')
                ->with('professionalProfile')
                ->find($selectedProfessionalId);
        }

        if ($selectedScheduleId) {
            $selectedSchedule = Schedule::find($selectedScheduleId);
        }

        $professionals = User::where('role', 'profesional')
            ->with('professionalProfile')
            ->get();

        return view('client.appointments.create', compact('professionals', 'selectedProfessionalId', 'selectedScheduleId', 'selectedConsultationType', 'selectedProfessional', 'selectedSchedule', 'selectedDate', 'selectedTime'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'professional_id' => 'required|exists:users,id',
            'schedule_id' => 'required|exists:schedules,id',
            'consultation_type' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'time' => 'nullable|date_format:H:i',
            'date' => 'required|date',
        ]);

        $user = Auth::user();

        // Check if schedule belongs to the selected professional
        $schedule = Schedule::where('id', $request->schedule_id)
            ->where('professional_id', $request->professional_id)
            ->first();

        if (!$schedule) {
            return back()->withErrors(['schedule_id' => 'Jadwal tidak valid atau sudah dipesan.']);
        }

        // Validasi kesesuaian hari
        $daysMap = [
            'Senin' => 'Monday', 'Selasa' => 'Tuesday', 'Rabu' => 'Wednesday',
            'Kamis' => 'Thursday', 'Jumat' => 'Friday', 'Sabtu' => 'Saturday', 'Minggu' => 'Sunday'
        ];
        
        $englishDay = $daysMap[$schedule->hari] ?? null;
        $requestDay = Carbon::parse($request->date)->format('l');

        if ($englishDay !== $requestDay) {
             return back()->withErrors(['date' => 'Tanggal tidak sesuai dengan hari jadwal yang dipilih.']);
        }

        // Validasi: Cek apakah slot waktu ini sudah ada appointment-nya
        $isSlotTaken = Appointment::where('professional_id', $request->professional_id)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->whereIn('status', ['pending', 'confirmed', 'awaiting_payment'])
            ->exists();

        if ($isSlotTaken) {
            return back()->withErrors(['time' => 'Maaf, slot waktu ini baru saja dipesan oleh orang lain. Silakan pilih jam lain.'])
                ->withInput();
        }

        // Ambil hasil tes kesehatan mental terbaru (dalam 2 minggu terakhir) untuk dilampirkan
        $latestAssessment = SelfAssessment::where('user_id', $user->id)
            ->where('taken_at', '>=', now()->subDays(14))
            ->orderBy('taken_at', 'desc')
            ->first();

        $finalNotes = $request->notes;
        if ($latestAssessment) {
            $finalNotes .= "\n\n[Lampiran Otomatis - Hasil Tes Kesehatan Mental Terbaru]:";
            $finalNotes .= "\n- {$latestAssessment->title}: {$latestAssessment->result} (Skor: {$latestAssessment->score}) pada {$latestAssessment->taken_at->format('d/m/Y')}";
        }

        $appointment = Appointment::create([
            'client_id' => $user->id,
            'professional_id' => $request->professional_id,
            'schedule_id' => $request->schedule_id,
            'consultation_type' => $request->consultation_type,
            'time' => $request->time, // Menyimpan waktu spesifik yang dipilih
            'date' => $request->date, // Menyimpan tanggal spesifik untuk reminder
            'status' => 'awaiting_payment', // Set status menunggu pembayaran
            'notes' => $finalNotes,
        ]);

        return redirect()->route('client.appointments.payment', $appointment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        // Ensure user can only view their own appointments
        $this->authorize('viewAsClient', $appointment);

        $appointment->load(['professional.professionalProfile', 'schedule']);

        return view('client.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        abort(403, 'Maaf, janji temu yang sudah dibuat tidak dapat diedit.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        abort(403, 'Maaf, janji temu yang sudah dibuat tidak dapat diedit.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        // Ensure user can only delete their own appointments
        $this->authorize('cancel', $appointment);

        // Only allow deleting if status is pending or awaiting_payment
        if (!in_array($appointment->status, ['pending', 'awaiting_payment'])) {
            return back()->withErrors(['appointment' => 'Cannot delete confirmed or completed appointments.']);
        }

        $appointment->delete();

        return redirect()->route('client.appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    /**
     * Get available schedules for a professional via AJAX
     */
    public function getSchedules(Request $request)
    {
        $request->validate([
            'professional_id' => 'required|exists:users,id',
        ]);

        \Log::info('getSchedules called', [
            'professional_id' => $request->professional_id,
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip()
        ]);

        $schedules = Schedule::where('professional_id', $request->professional_id)
            ->with('professional')
            ->get();

        \Log::info('Schedules found', [
            'count' => $schedules->count(),
            'schedules' => $schedules->toArray()
        ]);

        $availableSessions = [];
        $daysMap = [
            'Senin' => 'Monday', 'Selasa' => 'Tuesday', 'Rabu' => 'Wednesday',
            'Kamis' => 'Thursday', 'Jumat' => 'Friday', 'Sabtu' => 'Saturday', 'Minggu' => 'Sunday'
        ];

        $startDate = now();
        $endDate = now()->addWeeks(4); // Tampilkan jadwal untuk 4 minggu ke depan

        foreach ($schedules as $schedule) {
            $englishDay = $daysMap[$schedule->hari] ?? null;
            if (!$englishDay) {
                continue;
            }

            $date = $startDate->copy();
            // Pindah ke hari yang sesuai jika hari ini bukan hari jadwal
            if ($date->format('l') !== $englishDay) {
                $date->modify('next ' . $englishDay);
            }

            while ($date->lte($endDate)) {
                $dateString = $date->toDateString();
                
                $bookedTimes = Appointment::where('professional_id', $request->professional_id)
                    ->where('date', $dateString)
                    ->whereIn('status', ['pending', 'confirmed', 'awaiting_payment'])
                    ->pluck('time')
                    ->map(function($time) {
                        return Carbon::parse($time)->format('H:i');
                    })
                    ->toArray();

                $slots = [];
                $start = Carbon::parse($schedule->jam_mulai);
                $end = Carbon::parse($schedule->jam_selesai);

                while ($start->copy()->addHour()->lte($end)) {
                    $timeString = $start->format('H:i');

                    if ($date->isToday() && $start->copy()->lt(now())) {
                        $start->addHour();
                        continue;
                    }

                    if (!in_array($timeString, $bookedTimes)) {
                        $slots[] = $timeString;
                    }
                    $start->addHour();
                }

                if (count($slots) > 0) {
                    $availableSessions[] = [
                        'id' => $schedule->id . '|' . $dateString, // ID unik untuk frontend
                        'schedule_id' => $schedule->id,
                        'date' => $dateString,
                        'formatted_date' => $date->translatedFormat('l, d F Y'),
                        'hari' => $schedule->hari,
                        'jam_mulai' => $schedule->jam_mulai,
                        'jam_selesai' => $schedule->jam_selesai,
                        'available_slots' => $slots
                    ];
                }

                $date->addWeek();
            }
        }

        // Urutkan berdasarkan tanggal
        usort($availableSessions, function($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });

        return response()->json($availableSessions);
    }

    /**
     * Menampilkan halaman pembayaran.
     */
    public function payment(Appointment $appointment)
    {
        // Pastikan user yang akses adalah pemilik appointment
        $this->authorize('makePayment', $appointment);

        // Jika status bukan awaiting_payment, redirect ke index
        if ($appointment->status !== 'awaiting_payment') {
            return redirect()->route('client.appointments.index');
        }

        $appointment->load(['professional.professionalProfile', 'schedule']);

        return view('client.appointments.payment', compact('appointment'));
    }

    /**
     * Memproses pembayaran (Simulasi).
     */
    public function processPayment(Request $request, Appointment $appointment)
    {
        $this->authorize('makePayment', $appointment);

        $request->validate([
            'payment_method' => 'required|string|in:wallet,bank_transfer,qris',
        ]);

        $client = Auth::user();
        $price = $appointment->professional->professionalProfile->harga_sesi ?? 0;

        if ($request->payment_method === 'wallet') {
            $clientProfile = $client->clientProfile;
            if (!$clientProfile || $clientProfile->saldo_dompet < $price) {
                return back()->withErrors(['payment' => 'Saldo dompet tidak mencukupi. Silakan lakukan Top Up terlebih dahulu.']);
            }
            // Kurangi saldo client
            $clientProfile->decrement('saldo_dompet', $price);
        }

        $appointment->update([
            'status' => 'pending'
        ]);

        // Kirim notifikasi pembayaran berhasil ke client
        $client->notify(new PaymentSuccessNotification($appointment));

        // Kirim notifikasi janji temu baru ke profesional
        $appointment->professional->notify(new NewAppointmentNotification($appointment));

        return redirect()->route('client.appointments.index')->with('success', 'Pembayaran berhasil! Menunggu konfirmasi profesional.');
    }
}
