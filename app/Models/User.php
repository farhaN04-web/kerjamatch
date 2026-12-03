<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function profile()
    {
        return $this->hasOne(JobSeekerProfile::class);
    }
    public function workExperiences()
    {
        return $this->hasMany(WorkExperience::class);
    }

    public function organizationExperiences()
    {
        return $this->hasMany(OrganizationExperience::class);
    }
}