<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusNotification;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Menampilkan daftar janji temu yang sudah dibooking oleh client.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Appointment::where('professional_id', $user->id)
            ->with(['client.clientProfile', 'schedule']);

        if ($search) {
            $query->whereHas('client', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $appointments = $query->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->paginate(10);

        return view('professional.appointments.index', compact('appointments'));
    }

    /**
     * Update status janji temu (misal: Konfirmasi, Selesai, atau Batal).
     */
    public function update(Request $request, Appointment $appointment)
    {
        // Pastikan appointment ini milik profesional yang sedang login
        $this->authorize('updateStatus', $appointment);

        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $oldStatus = $appointment->status;
        $newStatus = $request->status;

        // Jika status berubah menjadi cancelled, kembalikan dana ke client
        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            $price = $appointment->professional->professionalProfile->harga_sesi ?? 0;
            
            // Refund saldo ke client
            if ($appointment->client && $appointment->client->clientProfile) {
                $appointment->client->clientProfile->increment('saldo_dompet', $price);
            }
        }

        // Jika status berubah menjadi completed, tambahkan dana ke saldo pendapatan profesional
        if ($newStatus === 'completed' && $oldStatus !== 'completed') {
            $price = $appointment->professional->professionalProfile->harga_sesi ?? 0;
            
            // Hitung komisi platform
            $commissionPercentage = Setting::where('key', 'commission_percentage')->value('value') ?? 0;
            $commissionAmount = $price * ($commissionPercentage / 100);
            $netIncome = $price - $commissionAmount;

            // Update saldo profesional
            $appointment->professional->professionalProfile->increment('saldo_pendapatan', $netIncome);
            
            // Simpan detail transaksi (Harga & Potongan) agar tercatat permanen
            $appointment->amount = $price;
            $appointment->admin_fee = $commissionAmount;
            // Save akan dipanggil di baris $appointment->update(...) di bawah, 
            // tapi kita perlu set atributnya dulu atau masukkan ke array update.
        }

        $appointment->update(['status' => $newStatus, 'amount' => $appointment->amount, 'admin_fee' => $appointment->admin_fee]);

        // Kirim notifikasi ke client jika status confirmed atau cancelled
        if (in_array($newStatus, ['confirmed', 'cancelled'])) {
            $appointment->client->notify(new AppointmentStatusNotification($appointment, $newStatus));
        }

        return back()->with('success', 'Status janji temu berhasil diperbarui.');
    }

    /**
     * Menampilkan form edit catatan medis.
     */
    public function editMedicalRecord(Appointment $appointment)
    {
        $this->authorize('manageMedicalRecord', $appointment);

        if ($appointment->status !== 'completed') {
            return redirect()->route('professional.appointments.index')
                ->withErrors('Catatan medis hanya dapat diisi untuk janji temu yang sudah selesai.');
        }

        return view('professional.appointments.medical_record', compact('appointment'));
    }

    /**
     * Menyimpan perubahan catatan medis.
     */
    public function updateMedicalRecord(Request $request, Appointment $appointment)
    {
        $this->authorize('manageMedicalRecord', $appointment);

        $request->validate([
            'catatan_medis' => 'nullable|string',
            'resep_digital' => 'nullable|string',
        ]);

        $appointment->update([
            'catatan_medis' => $request->catatan_medis,
            'resep_digital' => $request->resep_digital,
        ]);

        return redirect()->route('professional.appointments.index')->with('success', 'Catatan medis berhasil diperbarui.');
    }
}