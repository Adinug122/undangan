<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $slug_undangan
 * @property bool $aktif
 * @property string $nama_pria
 * @property string|null $nama_panggilan_pria
 * @property string|null $nama_orang_tua_pria
 * @property string|null $foto_pria
 * @property string $nama_wanita
 * @property string|null $nama_panggilan_wanita
 * @property string|null $nama_orang_tua_wanita
 * @property string|null $foto_wanita
 * @property string|null $teks_pembuka
 * @property string|null $teks_kutipan
 * @property string|null $sumber_kutipan
 * @property string|null $teks_penutup
 * @property CarbonImmutable|null $waktu_akad
 * @property string|null $lokasi_akad
 * @property CarbonImmutable|null $waktu_resepsi
 * @property string|null $lokasi_resepsi
 * @property string|null $alamat
 * @property string|null $tautan_peta
 * @property string|null $foto_sampul
 * @property string|null $berkas_musik
 * @property array<int, mixed>|null $galeri
 * @property string $warna_aksen
 * @property array<int, mixed>|null $rekening_hadiah
 * @property string $theme
 */
#[Fillable([
    'slug_undangan',
    'aktif',
    'nama_pria',
    'nama_panggilan_pria',
    'nama_orang_tua_pria',
    'foto_pria',
    'nama_wanita',
    'nama_panggilan_wanita',
    'nama_orang_tua_wanita',
    'foto_wanita',
    'teks_pembuka',
    'teks_kutipan',
    'sumber_kutipan',
    'teks_penutup',
    'waktu_akad',
    'lokasi_akad',
    'waktu_resepsi',
    'lokasi_resepsi',
    'alamat',
    'tautan_peta',
    'foto_sampul',
    'berkas_musik',
    'galeri',
    'warna_aksen',
    'rekening_hadiah',
    'theme',
])]
class Invitation extends Model
{
    /**
     * @var array<string, string>
     */
    public const THEME_OPTIONS = [
        'classic' => 'Classic — hangat dan serif',
        'minimal' => 'Minimal — bersih dan sans-serif',
        'undangan-jawa' => 'Undangan Jawa — tradisional dan elegan',
        'wayang' => 'Wayang — artistik dan klasik',
        'undangan-reality' => 'Reality — modern dan neon',
    ];

    /**
     * @return HasMany<Guest, $this>
     */
    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class, 'undangan_id');
    }

    /**
     * @return HasMany<Wish, $this>
     */
    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class, 'undangan_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'waktu_akad' => 'immutable_datetime',
            'waktu_resepsi' => 'immutable_datetime',
            'galeri' => 'array',
            'rekening_hadiah' => 'array',
        ];
    }
}
