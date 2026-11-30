<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'name', 'email', 'google_id', 'avatar', 'password', 'role', 'no_hp', 'kelas_jabatan', 'identitas_lengkap'])]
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
            'identitas_lengkap' => 'boolean',
        ];
    }

    public function getNameAttribute(): string
    {
        return $this->attributes['nama'] ?? '';
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['nama'] = $value;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeknisi(): bool
    {
        return $this->role === 'teknisi';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function tiketsSebagaiPelapor(): HasMany
    {
        return $this->hasMany(Tiket::class, 'pelapor_id');
    }

    public function tiketsSebagaiTeknisi(): HasMany
    {
        return $this->hasMany(Tiket::class, 'teknisi_id');
    }

    /**
     * URL foto profil (mendukung foto unggahan galeri lokal maupun URL avatar Google).
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->avatar)) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    /**
     * Cek apakah avatar tersimpan di storage lokal (bukan URL eksternal Google).
     */
    public function hasLocalAvatar(): bool
    {
        return ! empty($this->avatar)
            && ! str_starts_with($this->avatar, 'http://')
            && ! str_starts_with($this->avatar, 'https://');
    }
}
