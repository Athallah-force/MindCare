<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'amount',
        'bank_name',
        'account_number',
        'account_name',
        'status', // pending, approved, rejected, paid
        'requested_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }
}
