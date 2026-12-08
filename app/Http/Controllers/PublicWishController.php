<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicWishRequest;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;

class PublicWishController extends Controller
{
    public function store(StorePublicWishRequest $request, string $slug): RedirectResponse
    {
        $invitation = Invitation::query()
            ->where('slug_undangan', $slug)
            ->where('aktif', true)
            ->firstOrFail();

        $validated = $request->validated();
        $guestCode = $validated['kode_tamu'] ?? null;
        $guest = null;

        if (is_string($guestCode) && $guestCode !== '') {
            $guest = $invitation->guests()
                ->where('kode_tamu', $guestCode)
                ->firstOrFail();
        }

        $invitation->wishes()->create([
            'tamu_id' => $guest?->getKey(),
            'nama_pengirim' => $guest === null ? $validated['nama_pengirim'] : $guest->nama_tamu,
            'isi_ucapan' => $validated['isi_ucapan'],
        ]);

        $url = route('invitation.public', ['slug' => $invitation->slug_undangan]);

        if ($guest !== null) {
            $url .= '?'.http_build_query(['to' => $guest->kode_tamu]);
        }

        return redirect()
            ->to($url.'#ucapan')
            ->with('success', 'Terima kasih, ucapan dan doa Anda sudah tersimpan.');
    }
}
