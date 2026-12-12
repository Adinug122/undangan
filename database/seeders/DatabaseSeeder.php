<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Memulai seeding database...');

        // 1. Akun admin / pengguna default.
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Data undangan (harus dijalankan sebelum tamu & ucapan).
        $this->call(InvitationSeeder::class);
        $this->call(ThemeSeeder::class);

        // 3. Tamu undangan (bergantung pada undangan).
        $this->call(GuestSeeder::class);

        // 4. Ucapan doa (bergantung pada undangan & tamu).
        $this->call(WishSeeder::class);

        // 5. Testimoni & produk (independen).
        $this->call(TestimoniSeeder::class);
        $this->call(ProdukSeeder::class);

        $this->command->info('✅ Seeding selesai.');
    }
}
