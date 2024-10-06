<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = "users";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_number',
        'password',
        'user_type',
        'pass_stats',
    ];

    protected $dates = ['deleted_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // public function student()
    // {
    //     return $this->hasOne(Student::class, 'user_id');
    // }

    public function program_head()
{
    return $this->hasOne(Department::class, 'user_id');
}

public function department()
{
    return $this->hasOne(Department::class, 'department');
}

public function student()
{
    return $this->hasMany(ClassList::class, 'id_no', 'id_number');
}

public function faculty()
{
    return $this->hasOne(ClassList::class, 'faculty_id', 'id_number');
}
public function guidance()
{
    return $this->hasOne(Guidance::class, 'user_id');
}
public function mis()
{
    return $this->hasOne(Mis::class, 'user_id');
}
public function registrar()
{
    return $this->hasOne(Registrar::class, 'user_id');
}
    
}
