<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionalProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'no_str',
        'no_sipp',
        'gender',
        'profile_photo',
        'url_dokumen',
        'dokumen_str',
        'dokumen_sipp',
        'bio',
        'harga_sesi',
        'is_verified',
        'is_active',
        'saldo_pendapatan',
        'provinsi',
        'kota',
        'tempat_praktek',
    ];

    // protected $casts = [
    //     'saldo_pendapatan' => 'double',
    // ];

    /* =======================
     | RELATIONSHIPS
     ======================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specializations()
{
    return $this->belongsToMany(
        Specialization::class,
        'professional_specialization',
        'professional_id', // Foreign key di pivot table (merujuk ke users.id)
        'specialization_id', // Foreign key di pivot table (merujuk ke specializations.id)
        'user_id', // Local key di model ini (professional_profiles.user_id)
        'id' // Local key di model related (specializations.id)
    );
}

}
