<?php

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Locked]
    public int $invitationId;

    #[Locked]
    public ?int $guestId = null;

    public string $namaPengirim = '';

    public string $isiUcapan = '';

    public string $pesanSukses = '';

    public function mount(int $invitationId, ?int $guestId = null): void
    {
        $this->invitationId = $invitationId;
        $this->guestId = $guestId;

        $this->activeInvitation();
        $this->namaPengirim = $this->tamu?->nama_tamu ?? '';
    }

    public function submit(): void
    {
        $this->pesanSukses = '';

        $rateLimitKey = 'public-wishes:'.$this->invitationId.':'.(request()->ip() ?? 'unknown');

        if (! RateLimiter::attempt($rateLimitKey, 10, static fn (): bool => true, 60)) {
            $this->addError('isiUcapan', 'Terlalu banyak ucapan dikirim. Silakan coba lagi satu menit lagi.');

            return;
        }

        $this->namaPengirim = trim($this->namaPengirim);
        $this->isiUcapan = trim($this->isiUcapan);

        $rules = [
            'isiUcapan' => ['required', 'string', 'min:3', 'max:2000'],
        ];

        if ($this->guestId === null) {
            $rules['namaPengirim'] = ['required', 'string', 'max:255'];
        }

        $validated = $this->validate($rules, [
            'namaPengirim.required' => 'Nama pengirim wajib diisi.',
            'namaPengirim.max' => 'Nama pengirim maksimal 255 karakter.',
            'isiUcapan.required' => 'Ucapan wajib diisi.',
            'isiUcapan.min' => 'Ucapan minimal 3 karakter.',
            'isiUcapan.max' => 'Ucapan maksimal 2.000 karakter.',
        ]);

        $invitation = $this->activeInvitation();
        $guest = $this->guestForInvitation($invitation);

        $invitation->wishes()->create([
            'tamu_id' => $guest?->getKey(),
            'nama_pengirim' => $guest?->nama_tamu ?? $validated['namaPengirim'],
            'isi_ucapan' => $validated['isiUcapan'],
        ]);

        $this->reset('isiUcapan');
        $this->resetPage();
        $this->pesanSukses = 'Terima kasih, ucapan dan doa Anda sudah tersimpan.';
    }

    #[Computed]
    public function wishes(): LengthAwarePaginator
    {
        return $this->activeInvitation()
            ->wishes()
            ->latest()
            ->paginate(5);
    }

    #[Computed]
    public function tamu(): ?Guest
    {
        return $this->guestForInvitation($this->activeInvitation());
    }

    private function activeInvitation(): Invitation
    {
        return Invitation::query()
            ->whereKey($this->invitationId)
            ->where('aktif', true)
            ->firstOrFail();
    }

    private function guestForInvitation(Invitation $invitation): ?Guest
    {
        if ($this->guestId === null) {
            return null;
        }

        return $invitation->guests()->findOrFail($this->guestId);
    }
};
?>

<section class="section wishes" id="ucapan">
    <div class="section-heading">
        <p class="eyebrow">Ucapan & doa</p>
        <h2>Doa terbaik untuk kedua mempelai</h2>
        <p>Kirimkan ucapan hangat untuk mengiringi hari bahagia kami.</p>
    </div>

    @if ($pesanSukses !== '')
        <p class="form-success" role="status">{{ $pesanSukses }}</p>
    @endif

    <form class="wishes-form" wire:submit="submit">
        @if ($this->tamu)
            <label class="form-field">
                <span>Nama</span>
                <input type="text" value="{{ $this->tamu->nama_tamu }}" readonly>
            </label>
        @else
            <label class="form-field">
                <span>Nama</span>
                <input
                    type="text"
                    wire:model="namaPengirim"
                    autocomplete="name"
                    maxlength="255"
                    required
                >
                @error('namaPengirim')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </label>
        @endif

        <label class="form-field">
            <span>Ucapan dan doa</span>
            <textarea wire:model="isiUcapan" rows="4" minlength="3" maxlength="2000" required></textarea>
            @error('isiUcapan')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </label>

        <button class="button button--primary" type="submit" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">Kirim ucapan</span>
            <span wire:loading wire:target="submit">Mengirim...</span>
        </button>
    </form>

    <ul class="wishes-list">
        @forelse ($this->wishes as $wish)
            <li class="wish-card" wire:key="wish-{{ $wish->getKey() }}">
                <span class="wish-card__initial" aria-hidden="true">
                    {{ mb_substr($wish->nama_pengirim, 0, 1) }}
                </span>
                <div class="wish-card__body">
                    <p class="wish-card__name">{{ $wish->nama_pengirim }}</p>
                    <p class="wish-card__message">{{ $wish->isi_ucapan }}</p>
                    <time class="wish-card__date" datetime="{{ $wish->created_at?->toIso8601String() }}">
                        {{ $wish->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}
                    </time>
                </div>
            </li>
        @empty
            <li class="wishes-empty">Belum ada ucapan. Jadilah yang pertama mengirim doa.</li>
        @endforelse
    </ul>

    @if ($this->wishes->hasPages())
        <nav class="pagination" aria-label="Navigasi ucapan">
            <button
                class="button button--quiet"
                type="button"
                wire:click="previousPage"
                wire:loading.attr="disabled"
                @disabled($this->wishes->onFirstPage())
            >
                Sebelumnya
            </button>
            <span>Halaman {{ $this->wishes->currentPage() }} dari {{ $this->wishes->lastPage() }}</span>
            <button
                class="button button--quiet"
                type="button"
                wire:click="nextPage"
                wire:loading.attr="disabled"
                @disabled(! $this->wishes->hasMorePages())
            >
                Berikutnya
            </button>
        </nav>
    @endif
</section>
