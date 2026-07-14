<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use App\Models\Role;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'role_id',
    'phone_number', 'registration_number', 'roll_number', 'university_name',
    'school_department', 'program', 'semester', 'section', 'date_of_birth',
    'gender', 'address', 'city', 'state', 'country', 'zip_code',
    'emergency_contact', 'parent_guardian_name', 'parent_phone_number',
    'about_me', 'profile_photo', 'blood_group', 'fathers_name', 'mothers_name'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function progress()
    {
        return $this->hasMany(UserProgress::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
