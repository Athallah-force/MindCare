<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'professional_id',
        'schedule_id',
        'consultation_type',
        'time',
        'status',
        'notes',
        'catatan_medis',
        'resep_digital',
        'date',
        'reminder_h1_sent',
        'reminder_1h_sent',
        'amount',
        'admin_fee',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Cek apakah sesi chat aktif (Status confirmed & Tipe Online)
     */
    public function getIsChatActiveAttribute()
    {
        if ($this->status !== 'confirmed' || $this->consultation_type !== 'online') {
            return false;
        }

        // Jika ingin menambahkan logika waktu strict, tambahkan di sini.
        // Saat ini kita return true jika status confirmed dan online.
        return true;
    }
}
