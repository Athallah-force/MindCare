<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'is_booked',
    ];

    protected $casts = [
        'is_booked' => 'boolean',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
