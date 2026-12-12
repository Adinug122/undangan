<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake('id_ID')->name();

        return [
            'undangan_id' => Invitation::factory(),
            'nama_tamu' => $name,
            'kode_tamu' => Str::substr(Str::slug($name) ?: 'tamu', 0, 240),
            'nomor_telepon' => fake('id_ID')->phoneNumber(),
            'waktu_pertama_dibuka' => null,
        ];
    }

    /**
     * Indicate the guest has opened the invitation.
     *
     * @return static
     */
    public function opened(): static
    {
        return $this->state(fn (array $attributes) => [
            'waktu_pertama_dibuka' => now(),
        ]);
    }
}
