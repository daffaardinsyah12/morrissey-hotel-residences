<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'phone', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'resepsionis'], true);
    }

    public function homeUrl(): string
    {
        return $this->isStaff() ? route('staff.dashboard') : route('reservasi.saya');
    }

    public function getRoleLabelAttribute(): string
    {
        return ['admin' => 'Admin', 'resepsionis' => 'Resepsionis', 'tamu' => 'Tamu'][$this->role] ?? $this->role;
    }
}
