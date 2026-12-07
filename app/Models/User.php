<?php

namespace App\Models;

use App\Services\ProfileImageService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $table = 'pengguna';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDokter(): bool
    {
        return $this->role === 'dokter';
    }

    public function isPerawat(): bool
    {
        return false;
    }

    public function isMedis(): bool
    {
        return $this->role === 'dokter';
    }

    public function dokterProfile()
    {
        return $this->hasOne(Dokter::class, 'user_id');
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'user_id');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $url = ProfileImageService::resolveUrl($this->avatar);
        if ($url) {
            return $url;
        }

        if ($this->isDokter() && $this->dokterProfile) {
            return ProfileImageService::resolveUrl($this->dokterProfile->foto);
        }

        return null;
    }
}
