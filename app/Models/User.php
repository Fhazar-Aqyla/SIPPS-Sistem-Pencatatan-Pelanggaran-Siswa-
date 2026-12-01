<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    /**
     * Violations recorded by this user.
     */
    public function pelanggaranDicatat(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'dicatat_oleh');
    }

    /**
     * Coaching sessions handled by this counselor.
     */
    public function pembinaanDibina(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'pembina_id');
    }

    /**
     * Growth monitoring records created by this user.
     */
    public function perkembanganDicatat(): HasMany
    {
        return $this->hasMany(Perkembangan::class, 'dicatat_oleh');
    }

    /**
     * Check if the user is a Guru BK.
     */
    public function isGuruBk(): bool
    {
        return $this->role === 'guru_bk';
    }

    /**
     * Check if the user is an Administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
