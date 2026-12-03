<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSeekerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone_number',
        'photo_path',
        'about_me',
        'address',
        'certifications',
        'instagram',
        'github',
        'education_level',
        'major',
        'experience_years',
        'job_category_id',
        'preferred_job_type',
        'preferred_location',
        'expected_min_salary',
        'cv_path',
        'is_auto_apply_enabled'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preferredCategory()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_seeker_skills');
    }
}