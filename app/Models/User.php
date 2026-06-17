<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Firefly\FilamentBlog\Traits\HasBlog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasBlog, HasFactory, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'id_roles',
        'status',
        'avatar',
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

    // ─── RELATIONSHIPS ───────────────────────────────────────

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_roles', 'id_roles');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_user', 'id_user');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'id_user', 'id_user');
    }

    // ─── FILAMENT PANEL ACCESS ───────────────────────────────

    public function canAccessPanel(Panel $panel): bool
    {
        $panelId = $panel->getId();
        $userRole = $this->role?->nama_role;

        // Admin bisa akses semua panel
        if ($userRole === 'admin') {
            return true;
        }

        return match ($panelId) {
            'admin' => $userRole === 'admin',
            'manager' => $userRole === 'manajer',
            'kasir' => $userRole === 'staff_kasir',
            'gudang' => $userRole === 'staff_gudang',
            'pembeli' => $userRole === 'pembeli',
            default => false,
        };
    }

    public function getFilamentName(): string
    {
        return $this->nama ?? $this->email;
    }

    public function getNameAttribute()
    {
        return $this->nama;
    }

    // ─── ROLE HELPERS ────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role?->nama_role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role?->nama_role === 'manajer';
    }

    public function isKasir(): bool
    {
        return $this->role?->nama_role === 'staff_kasir';
    }

    public function isGudang(): bool
    {
        return $this->role?->nama_role === 'staff_gudang';
    }

    public function isPembeli(): bool
    {
        return $this->role?->nama_role === 'pembeli';
    }

    public function getRoleName(): string
    {
        return match ($this->role?->nama_role) {
            'admin' => 'Administrator',
            'manajer' => 'Manager',
            'staff_kasir' => 'Staf Kasir',
            'staff_gudang' => 'Staf Gudang',
            'pembeli' => 'Pembeli',
            default => 'Unknown',
        };
    }
}
