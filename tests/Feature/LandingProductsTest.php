<?php

use App\Models\Produk;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

it('shows products managed from the dashboard on the landing page', function () {
    Produk::query()->create([
        'nama_produk' => 'Undangan Premium',
        'harga' => 125000,
        'img' => 'produk/undangan-premium.jpg',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Undangan Premium')
        ->assertSee('Rp 125.000')
        ->assertSee('produk/undangan-premium.jpg');
});

it('shows an empty message when there are no products', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Belum ada produk untuk ditampilkan.');
});
