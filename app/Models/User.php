<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* =======================
     | RELATIONSHIPS
     ======================= */

    // Client profile (1 user = 1 client profile)
    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class);
    }

    // Professional profile (1 user = 1 professional profile)
    public function professionalProfile()
    {
        return $this->hasOne(ProfessionalProfile::class);
    }

    // Jadwal milik profesional
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'professional_id');
    }

    // Appointment sebagai client
    public function appointmentsAsClient()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    // Appointment sebagai profesional
    public function appointmentsAsProfessional()
    {
        return $this->hasMany(Appointment::class, 'professional_id');
    }

    public function messages()
{
    return $this->hasMany(Message::class, 'sender_id');
}

public function moodTrackers()
{
    return $this->hasMany(MoodTracker::class);
}

public function selfAssessments()
{
    return $this->hasMany(SelfAssessment::class);
}

public function withdrawals()
{
    return $this->hasMany(Withdrawal::class, 'professional_id');
}

// Review yang ditulis oleh user ini (sebagai client)
public function reviewsWritten()
{
    return $this->hasMany(Review::class, 'client_id');
}

// Review yang diterima user ini (sebagai profesional)
public function reviewsReceived()
{
    return $this->hasMany(Review::class, 'professional_id');
}

public function referralLettersCreated()
{
    return $this->hasMany(ReferralLetter::class, 'professional_id');
}

public function referralLettersReceived()
{
    return $this->hasMany(ReferralLetter::class, 'client_id');
}

}
