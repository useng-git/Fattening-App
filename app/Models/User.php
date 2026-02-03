<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role constants
    const ROLE_ADMIN = 'admin';
    const ROLE_PETERNAK = 'peternak';

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPeternak()
    {
        return $this->role === self::ROLE_PETERNAK;
    }

    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    // Scope untuk filter
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    public function scopePeternak($query)
    {
        return $query->where('role', self::ROLE_PETERNAK);
    }
}