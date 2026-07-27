<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama_lengkap', 'inisial', 'email', 'kata_sandi', 'peran',
    'foto_profil', 'is_aktif', 'nomor_telepon', 'lokasi',
])]
#[Hidden(['kata_sandi', 'remember_token'])]
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    public $timestamps = false;

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    protected function casts(): array
    {
        return ['is_aktif' => 'boolean'];
    }

    /**
     * ── ALIAS ──────────────────────────────────────────
     * Supaya view (index_blade.php) yang manggil $user->name,
     * $user->phone, $user->location, $user->avatar, $user->role
     * tidak perlu diubah sama sekali, walau kolom aslinya di
     * tabel `pengguna` namanya beda (Bahasa Indonesia).
     * ─────────────────────────────────────────────────── */
    public function getNameAttribute()
    {
        return $this->nama_lengkap;
    }

    public function getPhoneAttribute()
    {
        return $this->nomor_telepon;
    }

    public function getLocationAttribute()
    {
        return $this->lokasi;
    }

    public function getAvatarAttribute()
    {
        return $this->foto_profil;
    }

    public function getRoleAttribute()
    {
        return $this->peran;
    }
}