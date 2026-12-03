<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
    'company_name', 'company_logo', 'job_category_id', 'title', 
    'description', 'requirements', 'location', 'job_type', 
    'salary_min', 'salary_max', 'is_active', 'deadline'
];

    public function category()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_skills');
    }
}