<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationExperience extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel mengizinkan penyimpanan data
    protected $fillable = [
        'user_id',
        'organization_name',
        'role',
        'duration',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}