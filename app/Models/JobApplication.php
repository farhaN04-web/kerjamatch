<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = ['user_id', 'job_id', 'status', 'is_auto_applied'];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}