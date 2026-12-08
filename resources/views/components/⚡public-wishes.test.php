<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('public-wishes')
        ->assertStatus(200);
});
