<?php

use App\Models\Guest;
use Carbon\CarbonImmutable;

test('guest opening time is cast to an immutable date', function () {
    $guest = new Guest;
    $guest->setRawAttributes(['waktu_pertama_dibuka' => '2026-12-06 09:00:00']);

    expect($guest->waktu_pertama_dibuka)->toBeInstanceOf(CarbonImmutable::class);
});
