<?php

namespace Database\Seeders;

use App\Models\Guest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invitations = \App\Models\Invitation::all();

        if ($invitations->isEmpty()) {
            $this->command->warn('Tidak ada undangan. Jalankan InvitationSeeder terlebih dahulu.');

            return;
        }

        foreach ($invitations as $invitation) {
            // Setiap undangan dapat 6-12 tamu, sebagian sudah membuka undangan.
            Guest::factory(rand(6, 12))->create([
                'undangan_id' => $invitation->id,
            ])->each(fn (Guest $guest) => fake()->boolean(30)
                ? $guest->update(['waktu_pertama_dibuka' => now()])
                : null);
        }
    }
}
