<?php

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;

test('invitation decodes gallery and gift JSON as arrays', function () {
    $invitation = new Invitation;
    $invitation->setRawAttributes([
        'galeri' => '["galeri/gambar-1.jpg"]',
        'rekening_hadiah' => '[{"bank":"BCA","number":"1234567890","name":"Nama Pemilik"}]',
    ]);

    expect($invitation->galeri)->toBe(['galeri/gambar-1.jpg']);
    expect($invitation->rekening_hadiah)->toBe([
        ['bank' => 'BCA', 'number' => '1234567890', 'name' => 'Nama Pemilik'],
    ]);
});

test('models use Indonesian foreign keys for their relationships', function () {
    $invitation = new Invitation;
    $guest = new Guest;
    $wish = new Wish;

    expect($invitation->guests()->getForeignKeyName())->toBe('undangan_id');
    expect($invitation->wishes()->getForeignKeyName())->toBe('undangan_id');
    expect($guest->invitation()->getForeignKeyName())->toBe('undangan_id');
    expect($guest->wishes()->getForeignKeyName())->toBe('tamu_id');
    expect($wish->invitation()->getForeignKeyName())->toBe('undangan_id');
    expect($wish->guest()->getForeignKeyName())->toBe('tamu_id');
});
