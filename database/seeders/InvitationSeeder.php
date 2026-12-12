<?php

namespace Database\Seeders;

use App\Models\Invitation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvitationSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Undangan utama (demo) - ditetapkan manual agar stabil & bisa direferensikan.
        Invitation::factory()->create([
            'slug_undangan' => 'budi-dan-siti',
            'nama_pria' => 'Budi Santoso',
            'nama_panggilan_pria' => 'Budi',
            'nama_wanita' => 'Siti Rahayu',
            'nama_panggilan_wanita' => 'Siti',
            'teks_pembuka' => 'Bismillahirrahmanirrahim. Dalam hal yang bahagia ini, kami undang Saudara/i hadir resepsi pernikahan kami.',
            'teks_penutup' => 'Mohon doa restu dan kehadiran yang berbahagia.',
            'warna_aksen' => '#8A6F5C',
            'theme' => 'classic',
            'aktif' => true,
        ]);

        // Undangan tambahan dengan data palsu (Faker).
        Invitation::factory(8)->create();
    }
}
