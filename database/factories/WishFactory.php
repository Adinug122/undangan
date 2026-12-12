<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wish>
 */
class WishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'undangan_id' => Invitation::factory(),
            'tamu_id' => Guest::factory(),
            'nama_pengirim' => fake('id_ID')->name(),
            'isi_ucapan' => fake()->paragraph(),
        ];
    }

    /**
     * Indicate the wish is from an anonymous guest (no linked guest).
     *
     * @return static
     */
    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'tamu_id' => null,
        ]);
    }
}
