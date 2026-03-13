<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialization extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_spesialisasi',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function professionals()
    {
        return $this->belongsToMany(
            User::class,
            'professional_specialization',
            'specialization_id',
            'professional_id'
        );
    }
}
