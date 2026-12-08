<?php

use App\Filament\Resources\Invitations\Pages\ListInvitations;
use App\Models\Invitation;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Livewire;

uses(DatabaseTransactions::class);

function createThemeTestInvitation(array $attributes = []): Invitation
{
    return Invitation::query()->create(array_merge([
        'slug_undangan' => 'tema-'.Str::lower(Str::random(12)),
        'aktif' => true,
        'nama_pria' => 'Bima',
        'nama_wanita' => 'Ayu',
        'theme' => 'classic',
    ], $attributes));
}

it('renders the selected theme with server-side Open Graph metadata', function (string $theme) {
    $invitation = createThemeTestInvitation(['theme' => $theme]);

    $this->get(route('invitation.public', $invitation->slug_undangan))
        ->assertOk()
        ->assertViewIs("themes.{$theme}.show")
        ->assertSee($theme === 'wayang' ? 'data-theme="wayang"' : "themes/{$theme}.css", false)
        ->assertSee('property="og:title"', false)
        ->assertSee('The Wedding of Ayu &amp; Bima', false)
        ->assertSee(in_array($theme, ['undangan-jawa', 'wayang', 'undangan-reality'], true) ? 'BUKA UNDANGAN' : 'Buka Undangan')
        ->assertDontSee('Rangkaian acara')
        ->assertDontSee('Potret kebahagiaan')
        ->assertDontSee('Amplop digital');
})->with([
    'classic',
    'minimal',
    'undangan-jawa',
    'wayang',
    'undangan-reality',
]);

it('renders Wayang with saved invitation details and the public wishes form', function () {
    $invitation = createThemeTestInvitation([
        'theme' => 'wayang',
        'waktu_akad' => '2027-01-02 08:00:00',
        'waktu_resepsi' => '2027-01-02 11:00:00',
        'lokasi_akad' => 'Pendopo Akad',
        'lokasi_resepsi' => 'Pendopo Resepsi',
        'alamat' => 'Jalan Mataram No. 1',
        'tautan_peta' => 'https://maps.google.com/?q=Pendopo',
        'foto_sampul' => 'covers/wayang.jpg',
        'foto_wanita' => 'couples/ayu.jpg',
        'foto_pria' => 'couples/bima.jpg',
        'berkas_musik' => 'music/gamelan.mp3',
        'galeri' => ['gallery/portrait.jpg'],
        'rekening_hadiah' => [['bank' => 'BCA', 'number' => '123456', 'name' => 'Ayu Bima']],
        'teks_pembuka' => 'Cerita khusus untuk undangan Wayang.',
    ]);

    $this->get(route('invitation.public', $invitation->slug_undangan))
        ->assertOk()
        ->assertViewIs('themes.wayang.show')
        ->assertSee('id="scene"', false)
        ->assertSee('data-countdown=', false)
        ->assertSee('Cerita khusus untuk undangan Wayang.')
        ->assertSee('Ayu')
        ->assertSee('Bima')
        ->assertSee('Pendopo Akad')
        ->assertSee('Pendopo Resepsi')
        ->assertSee('a.n. Ayu Bima')
        ->assertSee('123456')
        ->assertSee('/img/banks/bca.svg')
        ->assertSee('/storage/covers/wayang.jpg')
        ->assertSee('/storage/gallery/portrait.jpg')
        ->assertSee('/storage/music/gamelan.mp3')
        ->assertSee('wire:submit="submit"', false)
        ->assertDontSee('Erik')
        ->assertDontSee('Galuh')
        ->assertDontSee('rsvp.store')
        ->assertDontSee('/images/');
});

it('falls back to the classic theme when the saved theme is unknown', function () {
    $invitation = createThemeTestInvitation(['theme' => 'tema-tidak-tersedia']);

    $this->get(route('invitation.public', $invitation->slug_undangan))
        ->assertOk()
        ->assertViewIs('themes.classic.show')
        ->assertSee('themes/classic.css', false);
});

it('loads the parallax assets and scene for immersive themes', function (string $theme, string $style, string $script, bool $hasWayang) {
    $invitation = createThemeTestInvitation(['theme' => $theme]);

    $response = $this->get(route('invitation.public', $invitation->slug_undangan))->assertOk();

    if ($theme === 'wayang') {
        $response
            ->assertSee('https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js', false)
            ->assertSee('id="scene"', false)
            ->assertSee('id="bg"', false)
            ->assertDontSee('id="mainWayang"', false);

        return;
    }

    $response
        ->assertSee(asset($style), false)
        ->assertSee(asset($script), false)
        ->assertSee('id="journey"', false)
        ->assertSee('id="sceneHost"', false);

    if ($hasWayang) {
        $response->assertSee('id="mainWayang"', false);
    }
})->with([
    'jawa' => ['undangan-jawa', 'css/undangan-jawa.css', 'js%20copy/undangan-jawa.js', true],
    'wayang' => ['wayang', 'css/undangan-jawa.css', 'js%20copy/undangan-jawa.js', true],
    'reality' => ['undangan-reality', 'css/undangan-reality.css', 'js%20copy/undangan.js', false],
]);

it('updates an invitation theme from the dashboard table dropdown', function () {
    $invitation = createThemeTestInvitation();
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel('admin');

    Livewire::test(ListInvitations::class)
        ->assertTableColumnExists('theme')
        ->call('updateTableColumnState', 'theme', (string) $invitation->getKey(), 'wayang')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('invitations', [
        'id' => $invitation->getKey(),
        'theme' => 'wayang',
    ]);
});

it('stores public wishes against the selected invitation', function () {
    $invitation = createThemeTestInvitation();

    Livewire::test('public-wishes', ['invitationId' => $invitation->getKey()])
        ->set('namaPengirim', 'Sinta')
        ->set('isiUcapan', 'Selamat menempuh hidup baru.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('Terima kasih, ucapan dan doa Anda sudah tersimpan.');

    $this->assertDatabaseHas('wishes', [
        'undangan_id' => $invitation->getKey(),
        'tamu_id' => null,
        'nama_pengirim' => 'Sinta',
        'isi_ucapan' => 'Selamat menempuh hidup baru.',
    ]);
});

it('uses the linked guest name instead of a submitted name', function () {
    $invitation = createThemeTestInvitation();
    $guest = $invitation->guests()->create([
        'nama_tamu' => 'Nadia',
        'kode_tamu' => 'nadia-'.Str::lower(Str::random(8)),
    ]);

    Livewire::test('public-wishes', [
        'invitationId' => $invitation->getKey(),
        'guestId' => $guest->getKey(),
    ])
        ->set('namaPengirim', 'Nama Palsu')
        ->set('isiUcapan', 'Semoga selalu bahagia.')
        ->call('submit')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('wishes', [
        'undangan_id' => $invitation->getKey(),
        'tamu_id' => $guest->getKey(),
        'nama_pengirim' => 'Nadia',
        'isi_ucapan' => 'Semoga selalu bahagia.',
    ]);
});

it('rejects a guest linked to a different invitation', function () {
    $invitation = createThemeTestInvitation();
    $otherInvitation = createThemeTestInvitation();
    $guest = $otherInvitation->guests()->create([
        'nama_tamu' => 'Tamu Undangan Lain',
        'kode_tamu' => 'tamu-'.Str::lower(Str::random(8)),
    ]);

    Livewire::test('public-wishes', [
        'invitationId' => $invitation->getKey(),
        'guestId' => $guest->getKey(),
    ])->assertStatus(404);
});

it('validates required wish fields', function () {
    $invitation = createThemeTestInvitation();

    Livewire::test('public-wishes', ['invitationId' => $invitation->getKey()])
        ->call('submit')
        ->assertHasErrors([
            'namaPengirim' => 'required',
            'isiUcapan' => 'required',
        ]);
});

it('rate limits repeated wish submissions', function () {
        $invitation = createThemeTestInvitation();
        $key = 'public-wishes:'.$invitation->getKey().':'.(request()->ip() ?? 'unknown');

        for ($attempt = 0; $attempt < 10; $attempt++) {
            RateLimiter::hit($key, 60);
        }

        Livewire::test('public-wishes', ['invitationId' => $invitation->getKey()])
            ->set('namaPengirim', 'Sinta')
            ->set('isiUcapan', 'Semoga bahagia.')
            ->call('submit')
            ->assertHasErrors(['isiUcapan']);

        $this->assertDatabaseMissing('wishes', [
            'undangan_id' => $invitation->getKey(),
            'nama_pengirim' => 'Sinta',
        ]);
});

it('does not render inactive invitations', function () {
    $invitation = createThemeTestInvitation(['aktif' => false]);

    $this->get(route('invitation.public', $invitation->slug_undangan))
        ->assertNotFound();
});
