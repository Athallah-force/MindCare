<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'client_id',
        'appointment_id',
        'destination_facility',
        'destination_doctor',
        'diagnosis',
        'reason',
        'notes',
    ];

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}