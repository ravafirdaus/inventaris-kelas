<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'npm_or_nip',
        'name',
        'email',
        'password',
        'role',
        'class_name',
        'phone_number',
        'ktm_image_url',
        'is_active',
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Peminjaman yang diajukan oleh user ini.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Peminjaman yang diverifikasi oleh user ini (sekdos/admin).
     */
    public function verifiedLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'verified_by');
    }

    // ── Helper Checks ──────────────────────────────────────

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isSekdos(): bool
    {
        return $this->role === 'sekdos';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
