@livewire('public-wishes', [
    'invitationId' => $undangan->getKey(),
    'guestId' => $tamu?->getKey(),
])
