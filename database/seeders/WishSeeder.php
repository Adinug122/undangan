<?php

namespace Database\Seeders;

use App\Models\Wish;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WishSeeder extends Seeder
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
            $guests = $invitation->guests;

            // Setiap undangan mendapatkan 4-10 ucapan, sebagian dari tamu yang terdaftar.
            Wish::factory(rand(4, 10))->create([
                'undangan_id' => $invitation->id,
                'tamu_id' => $guests->random()->id ?? null,
            ]);
        }
    }
}
