<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    /**
     * Client melihat detail janji temu mereka.
     */
    public function viewAsClient(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->client_id;
    }

    /**
     * Client melakukan pembayaran.
     */
    public function makePayment(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->client_id;
    }

    /**
     * Client membatalkan janji temu.
     */
    public function cancel(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->client_id;
    }

    /**
     * Client membuat review untuk janji temu ini.
     */
    public function createReview(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->client_id;
    }

    /**
     * Profesional memperbarui status janji temu.
     */
    public function updateStatus(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->professional_id;
    }

    /**
     * Profesional mengelola catatan medis.
     */
    public function manageMedicalRecord(User $user, Appointment $appointment): bool
    {
        return $user->id === $appointment->professional_id;
    }

    /**
     * Akses Chat Room (Client & Profesional).
     */
    public function accessChat(User $user, Appointment $appointment): Response
    {
        // 1. Cek Partisipan
        if ($appointment->client_id !== $user->id && $appointment->professional_id !== $user->id) {
            return Response::deny('Anda tidak memiliki akses ke sesi ini.');
        }

        // 2. Cek Tipe Konsultasi
        if ($appointment->consultation_type !== 'online') {
            return Response::deny('Fitur chat hanya tersedia untuk konsultasi online.');
        }

        // 3. Cek Status
        if (!in_array($appointment->status, ['confirmed', 'completed', 'cancelled'])) {
            return Response::deny('Sesi chat belum dimulai atau status janji temu tidak valid.');
        }

        return Response::allow();
    }

    /**
     * Izin Mengirim Pesan (Hanya saat sesi aktif/confirmed).
     */
    public function sendMessage(User $user, Appointment $appointment): Response
    {
        $access = $this->accessChat($user, $appointment);

        if ($access->denied()) {
            return $access;
        }

        if ($appointment->status !== 'confirmed') {
            return Response::deny('Sesi konsultasi telah berakhir. Anda tidak dapat mengirim pesan lagi.');
        }

        return Response::allow();
    }
}