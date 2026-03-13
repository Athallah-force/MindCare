<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'client_id',
        'professional_id',
        'rating',
        'comment',
        'admin_reply',
        'professional_reply',
        'professional_replied_at',
        'is_anonymous',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}