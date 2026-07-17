<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKonten extends Model
{
    protected $table = 'kategori_konten';

    protected $fillable = [
        'platform',
        'nama_kategori',
    ];

    /**
     * Cek apakah kategori sedang digunakan di metric
     */
    public function metrics()
    {
        return $this->hasMany(PlatformMetric::class, 'category', 'nama_kategori')
                    ->where('platform', $this->platform);
    }
}
