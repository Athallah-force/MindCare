<?php

use App\Models\Appointment;
use App\Notifications\AppointmentReminderNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Definisi Command untuk Pengingat Janji Temu
Artisan::command('appointments:send-reminders', function () {
    $this->info('Memulai proses pengiriman pengingat...');

    // 1. Reminder H-1 (Besok)
    $tomorrow = Carbon::tomorrow()->format('Y-m-d');
    $appointmentsH1 = Appointment::where('status', 'confirmed')
        ->whereDate('date', $tomorrow)
        ->where('reminder_h1_sent', false)
        ->with(['client', 'professional'])
        ->get();

    foreach ($appointmentsH1 as $appt) {
        if ($appt->client) $appt->client->notify(new AppointmentReminderNotification($appt, 'h-1'));
        // Opsional: Kirim juga ke profesional
        // if ($appt->professional) $appt->professional->notify(new AppointmentReminderNotification($appt, 'h-1'));
        
        $appt->update(['reminder_h1_sent' => true]);
    }
    $this->info("Terkirim " . $appointmentsH1->count() . " pengingat H-1.");

    // 2. Reminder 1 Jam Sebelumnya
    $now = Carbon::now();
    $oneHourLater = Carbon::now()->addHour()->addMinutes(10); // Buffer waktu
    
    $appointments1H = Appointment::where('status', 'confirmed')
        ->whereDate('date', $now->format('Y-m-d'))
        ->where('reminder_1h_sent', false)
        ->whereBetween('time', [$now->format('H:i:s'), $oneHourLater->format('H:i:s')])
        ->with(['client', 'professional'])
        ->get();

    foreach ($appointments1H as $appt) {
        if ($appt->client) $appt->client->notify(new AppointmentReminderNotification($appt, '1h'));
        if ($appt->professional) $appt->professional->notify(new AppointmentReminderNotification($appt, '1h'));
        
        $appt->update(['reminder_1h_sent' => true]);
    }
    $this->info("Terkirim " . $appointments1H->count() . " pengingat 1 jam sebelum sesi.");

})->purpose('Kirim notifikasi pengingat H-1 dan 1 jam sebelum janji temu');

// Jadwalkan command berjalan setiap jam
Schedule::command('appointments:send-reminders')->hourly();
