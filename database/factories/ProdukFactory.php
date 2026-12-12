<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_produk' => fake('id_ID')->word().' Hadiah',
            'harga' => fake()->randomElement([150000, 250000, 350000, 500000, 750000, 1000000]),
            'img' => null,
        ];
    }
}
