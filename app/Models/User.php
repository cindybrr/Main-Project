<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Role constants (biar konsisten)
     */
    public const ROLE_STAFF   = 'staff';
    public const ROLE_FINANCE = 'finance';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN   = 'admin';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /* =========================
     |  ROLE CHECKER (HELPER)
     |=========================*/

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    public function isFinance(): bool
    {
        return $this->role === self::ROLE_FINANCE;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /* =========================
     |  QUERY SCOPES (OPSIONAL)
     |=========================*/

    public function scopeStaff($query)
    {
        return $query->where('role', self::ROLE_STAFF);
    }

    public function scopeFinance($query)
    {
        return $query->where('role', self::ROLE_FINANCE);
    }

    public function scopeManager($query)
    {
        return $query->where('role', self::ROLE_MANAGER);
    }
}
