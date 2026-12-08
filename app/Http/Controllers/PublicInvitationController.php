<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Support\BankLogo;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    public function home(Request $request): View
    {
        $invitation = Invitation::query()
            ->where('aktif', true)
            ->latest('id')
            ->first();

        if ($invitation === null) {
            return view('welcome-empty');
        }

        return $this->renderInvitation($request, $invitation);
    }

    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::query()
            ->where('slug_undangan', $slug)
            ->where('aktif', true)
            ->firstOrFail();

        return $this->renderInvitation($request, $invitation);
    }

    private function renderInvitation(Request $request, Invitation $invitation): View
    {
        $guestCode = $request->query('to');

        if ($guestCode !== null && (! is_string($guestCode) || strlen($guestCode) > 255)) {
            abort(404);
        }

        $guest = null;

        if (is_string($guestCode) && $guestCode !== '') {
            $guest = $invitation->guests()
                ->where('kode_tamu', $guestCode)
                ->firstOrFail();

            if ($guest->waktu_pertama_dibuka === null) {
                $invitation->guests()
                    ->whereKey($guest->getKey())
                    ->whereNull('waktu_pertama_dibuka')
                    ->update(['waktu_pertama_dibuka' => now()]);

                $guest->refresh();
            }
        }

        $dataUndangan = $this->invitationData($invitation);
        $tema = array_key_exists($invitation->theme, Invitation::THEME_OPTIONS)
            ? $invitation->theme
            : 'classic';
        $namaPasangan = $dataUndangan['bride']['nick'].' & '.$dataUndangan['groom']['nick'];
        $judulMeta = 'The Wedding of '.$namaPasangan;
        $deskripsiMeta = trim(strip_tags((string) $invitation->teks_pembuka));

        if ($deskripsiMeta === '') {
            $deskripsiMeta = 'Dengan penuh kebahagiaan, kami mengundang Anda ke pernikahan '.$namaPasangan.'.';
        }

        $warnaAksen = preg_match('/\A#[0-9a-fA-F]{6}\z/', $invitation->warna_aksen) === 1
            ? $invitation->warna_aksen
            : '#8A6F5C';

        return view("themes.{$tema}.show", [
            'undangan' => $invitation,
            'tema' => $tema,
            'warnaAksen' => $warnaAksen,
            'dataUndangan' => $dataUndangan,
            'tamu' => $guest,
            'kodeTamu' => $guest?->kode_tamu,
            'namaTamu' => $guest === null ? 'Bapak/Ibu/Saudara/i' : $guest->nama_tamu,
            'judulMeta' => $judulMeta,
            'deskripsiMeta' => Str::limit($deskripsiMeta, 200),
            'gambarMeta' => $this->publicAssetUrl($invitation->foto_sampul)
                ?? $this->publicAssetUrl($invitation->foto_wanita)
                ?? $this->publicAssetUrl($invitation->foto_pria),
            'urlMeta' => $request->fullUrl(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function invitationData(Invitation $invitation): array
    {
        $events = [];

        foreach ([
            [
                'name' => 'Akad',
                'note' => 'Acara akad akan dilaksanakan pada',
                'date' => $invitation->waktu_akad,
                'place' => $invitation->lokasi_akad,
            ],
            [
                'name' => 'Resepsi',
                'note' => 'Acara resepsi akan dilaksanakan pada',
                'date' => $invitation->waktu_resepsi,
                'place' => $invitation->lokasi_resepsi,
            ],
        ] as $event) {
            if ($event['date'] === null) {
                continue;
            }

            $events[] = [
                'name' => $event['name'],
                'note' => $event['note'],
                'date' => $event['date']->toDateString(),
                'formattedDate' => $event['date']->locale('id')->translatedFormat('l, d F Y'),
                'start' => $event['date']->format('H:i'),
                'end' => null,
                'place' => $event['place'] ?? '',
                'address' => $invitation->alamat ?? '',
                'maps' => $this->safeExternalUrl($invitation->tautan_peta),
                'calendarUrl' => $this->calendarUrl(
                    $event['name'],
                    $event['date'],
                    $event['place'] ?? '',
                    $invitation,
                ),
            ];
        }

        $gallery = [];

        foreach (is_array($invitation->galeri) ? $invitation->galeri : [] as $path) {
            if (! is_string($path)) {
                continue;
            }

            $url = $this->publicAssetUrl($path);

            if ($url !== null) {
                $gallery[] = $url;
            }
        }

        $gifts = [];

        foreach (is_array($invitation->rekening_hadiah) ? $invitation->rekening_hadiah : [] as $gift) {
            if (! is_array($gift)) {
                continue;
            }

            $bank = $gift['bank'] ?? null;
            $number = $gift['number'] ?? null;
            $name = $gift['name'] ?? null;
            $logo = $gift['logo'] ?? null;

            if (! is_string($bank) || ! is_string($number) || ! is_string($name)) {
                continue;
            }

            $gifts[] = [
                'bank' => $bank,
                'number' => $number,
                'holder' => $name,
                'logo' => $this->publicAssetUrl(is_string($logo) ? $logo : null)
                    ?? BankLogo::url($bank),
            ];
        }

        return [
            'music' => $this->publicAssetUrl($invitation->berkas_musik) ?? '',
            'cover' => $this->publicAssetUrl($invitation->foto_sampul) ?? '',
            'city' => $invitation->lokasi_akad
                ?: $invitation->lokasi_resepsi
                ?: $invitation->alamat
                ?: '',
            'akadAt' => $invitation->waktu_akad?->toIso8601String(),
            'weddingDate' => $invitation->waktu_akad?->locale('id')->translatedFormat('l, d F Y'),
            'bride' => [
                'nick' => $invitation->nama_panggilan_wanita ?: $invitation->nama_wanita,
                'name' => $invitation->nama_wanita,
                'photo' => $this->publicAssetUrl($invitation->foto_wanita),
                'ig' => null,
                'parents' => $invitation->nama_orang_tua_wanita ?? '',
            ],
            'groom' => [
                'nick' => $invitation->nama_panggilan_pria ?: $invitation->nama_pria,
                'name' => $invitation->nama_pria,
                'photo' => $this->publicAssetUrl($invitation->foto_pria),
                'ig' => null,
                'parents' => $invitation->nama_orang_tua_pria ?? '',
            ],
            'opening' => $invitation->teks_pembuka ?? '',
            'quote' => $invitation->teks_kutipan ?? '',
            'quoteSource' => $invitation->sumber_kutipan ?? '',
            'events' => $events,
            'gallery' => $gallery,
            'gifts' => $gifts,
            'closing' => $invitation->teks_penutup ?? '',
        ];
    }

    private function publicAssetUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (preg_match('/^https?:\\/\\//i', $path) === 1) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    private function safeExternalUrl(?string $url): string
    {
        if ($url === null || trim($url) === '') {
            return '';
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true)
            ? $url
            : '';
    }

    private function calendarUrl(
        string $eventName,
        CarbonImmutable $date,
        string $place,
        Invitation $invitation,
    ): string
    {
        $start = $date->setTimezone('Asia/Jakarta');
        $end = $start->addHours(2);
        $coupleNames = ($invitation->nama_panggilan_wanita ?: $invitation->nama_wanita)
            .' & '.($invitation->nama_panggilan_pria ?: $invitation->nama_pria);
        $location = implode(', ', array_filter([
            $place,
            $invitation->alamat,
        ]));

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $eventName.' '.$coupleNames,
            'dates' => $start->format('Ymd\THis').'/'.$end->format('Ymd\THis'),
            'ctz' => 'Asia/Jakarta',
            'location' => $location,
        ], '', '&', PHP_QUERY_RFC3986);
    }
}
