<?php

namespace Database\Seeders;

use App\Models\Invitation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $themes = [
            'classic' => [
                'slug_undangan' => 'tema-classic',
                'nama_pria' => 'Ahmad Rizal',
                'nama_panggilan_pria' => 'Ahmad',
                'nama_wanita' => 'Siti Aminah',
                'nama_panggilan_wanita' => 'Siti',
                'warna_aksen' => '#8A6F5C',
            ],
            'minimal' => [
                'slug_undangan' => 'tema-minimal',
                'nama_pria' => 'Budi Santoso',
                'nama_panggilan_pria' => 'Budi',
                'nama_wanita' => 'Dewi Lestari',
                'nama_panggilan_wanita' => 'Dewi',
                'warna_aksen' => '#1F2937',
            ],
            'undangan-jawa' => [
                'slug_undangan' => 'tema-undangan-jawa',
                'nama_pria' => 'Joko Prasetyo',
                'nama_panggilan_pria' => 'Joko',
                'nama_wanita' => 'Sri Wahyuni',
                'nama_panggilan_wanita' => 'Sri',
                'warna_aksen' => '#7B3F00',
            ],
            'wayang' => [
                'slug_undangan' => 'tema-wayang',
                'nama_pria' => 'Arjuna',
                'nama_panggilan_pria' => 'Arjuna',
                'nama_wanita' => 'Subhadra',
                'nama_panggilan_wanita' => 'Subhadra',
                'warna_aksen' => '#B5651D',
            ],
            'undangan-reality' => [
                'slug_undangan' => 'tema-undangan-reality',
                'nama_pria' => 'Reza Pahlevi',
                'nama_panggilan_pria' => 'Reza',
                'nama_wanita' => 'Nadira Azizah',
                'nama_panggilan_wanita' => 'Nadira',
                'warna_aksen' => '#DC2626',
            ],
        ];

        foreach ($themes as $theme => $data) {
            Invitation::create(array_merge($data, [
                'teks_pembuka' => 'Assalamu\'alaikum warahmatullahi wabarakatuh, kami undang Anda hadir dalam acara pernikahan kami.',
                'teks_penutup' => 'Mohon doa restu dan kehadiran yang berbahagia bagi kami.',
                'theme' => $theme,
                'aktif' => true,
            ]));
        }
    }
}
