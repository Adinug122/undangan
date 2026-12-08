<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $undangan_id
 * @property string $nama_tamu
 * @property string $kode_tamu
 * @property string|null $nomor_telepon
 * @property CarbonImmutable|null $waktu_pertama_dibuka
 */
#[Fillable(['undangan_id', 'nama_tamu', 'kode_tamu', 'nomor_telepon'])]
class Guest extends Model
{
    public static function generateUniqueCodeFromName(string $name, int|string|null $ignoreId = null): string
    {
        $base = Str::substr(Str::slug($name) ?: 'tamu', 0, 240);
        $base = rtrim($base, '-') ?: 'tamu';
        $keyName = static::query()->getModel()->getKeyName();

        for ($suffix = 1; ; $suffix++) {
            $ending = $suffix === 1 ? '' : "-{$suffix}";
            $code = Str::substr($base, 0, 255 - strlen($ending)).$ending;
            $query = static::query()->where('kode_tamu', $code);

            if ($ignoreId !== null) {
                $query->where($keyName, '!=', $ignoreId);
            }

            if (! $query->exists()) {
                return $code;
            }
        }
    }

    /**
     * @return BelongsTo<Invitation, $this>
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class, 'undangan_id');
    }

    /**
     * @return HasMany<Wish, $this>
     */
    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class, 'tamu_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_pertama_dibuka' => 'immutable_datetime',
        ];
    }
}
