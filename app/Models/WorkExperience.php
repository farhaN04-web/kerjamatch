<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    use HasFactory;

    // Tambahkan baris ini juga
    protected $fillable = [
        'user_id',
        'company_name',
        'position',
        'duration',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}