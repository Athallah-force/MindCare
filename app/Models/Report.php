<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'professional_id',
        'client_id',
        'summary',
        'recommendation',
        'is_confidential',
    ];

    protected $casts = [
        'is_confidential' => 'boolean',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
