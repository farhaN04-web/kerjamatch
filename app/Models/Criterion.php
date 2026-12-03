<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'attribute_type', 'is_active'];

    public function weight()
    {
        return $this->hasOne(CriterionWeight::class);
    }
}