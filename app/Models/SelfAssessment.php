<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelfAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'score',
        'result',
        'recommendation',
        'taken_at',
    ];

    protected $casts = [
        'taken_at' => 'datetime',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
