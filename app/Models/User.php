<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function harvests()
    {
        return $this->hasMany(\App\Models\Harvest::class, 'farmer_id');
    }

    public function distributions()
    {
        return $this->hasMany(\App\Models\Distribution::class, 'collector_id');
    }
    public function isPetani()
    {
        return $this->role === 'petani';
    }

    public function isPengepul()
    {
        return $this->role === 'pengepul';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
