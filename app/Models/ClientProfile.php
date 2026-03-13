<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'tgl_lahir',
        'no_hp',
        'gender',
        'provinsi',
        'kota',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
