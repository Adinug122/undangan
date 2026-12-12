<?php

namespace Database\Factories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    /**
     * The current password being used by the factory.
     *
     * @var array<string, mixed>
     */
    protected static array $themes = [
        'classic',
        'minimal',
        'undangan-jawa',
        'wayang',
        'undangan-reality',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $groom = fake('id_ID')->name();
        $bride = fake('id_ID')->name();
        $slug = Str::slug("{$groom}-dan-{$bride}");

        $akad = fake()->dateTimeBetween('+1 month', '+6 months');
        $resepsi = (clone $akad)->modify('+2 hours');

        return [
            'slug_undangan' => static::uniqueSlug($slug),
            'aktif' => true,
            'nama_pria' => $groom,
            'nama_panggilan_pria' => fake('id_ID')->firstName(),
            'nama_orang_tua_pria' => fake('id_ID')->name(),
            'foto_pria' => null,
            'nama_wanita' => $bride,
            'nama_panggilan_wanita' => fake('id_ID')->firstName(),
            'nama_orang_tua_wanita' => fake('id_ID')->name(),
            'foto_wanita' => null,
            'teks_pembuka' => 'Assalamu\'alaikum warahmatullahi wabarakatuh, kamiundang Anda hadir dalam acara pernikahan kami.',
            'teks_kutipan' => fake()->sentence(),
            'sumber_kutipan' => 'Al-Qur\'an',
            'teks_penutup' => 'Mohon doa restu dan kehadiran yang berbahagia bagi kami.',
            'waktu_akad' => Carbon::instance($akad),
            'lokasi_akad' => fake()->address(),
            'waktu_resepsi' => Carbon::instance($resepsi),
            'lokasi_resepsi' => fake()->address(),
            'alamat' => fake()->address(),
            'tautan_peta' => fake()->url(),
            'foto_sampul' => null,
            'berkas_musik' => null,
            'galeri' => null,
            'warna_aksen' => '#8A6F5C',
            'rekening_hadiah' => null,
            'theme' => fake()->randomElement(static::$themes),
        ];
    }

    /**
     * Generate a unique slug.
     *
     * @param string $slug
     * @return string
     */
    protected static function uniqueSlug(string $slug): string
    {
        $candidate = $slug;
        $suffix = 1;

        while (Invitation::query()->where('slug_undangan', $candidate)->exists()) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Indicate the invitation is inactive.
     *
     * @return static
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'aktif' => false,
        ]);
    }

    /**
     * Indicate the invitation is an upcoming wedding.
     *
     * @return static
     */
    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_akad' => Carbon::parse(fake()->dateTimeBetween('+1 week', '+3 months')),
            'waktu_resepsi' => null,
            'aktif' => true,
        ]);
    }
}
