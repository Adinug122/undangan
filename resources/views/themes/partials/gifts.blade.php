@if (count($dataUndangan['gifts']) > 0)
    <section class="section gifts" id="hadiah">
        <div class="section-heading">
            <p class="eyebrow">Tanda kasih</p>
            <h2>Amplop digital</h2>
            <p>Doa restu Anda adalah hadiah terbaik. Jika berkenan, tanda kasih dapat dikirim melalui:</p>
        </div>
        <div class="gifts__grid">
            @foreach ($dataUndangan['gifts'] as $gift)
                <article class="gift-card" x-data="{ copied: false, copyError: false }">
                    <img
                        class="gift-card__logo"
                        src="{{ $gift['logo'] }}"
                        alt="Logo {{ $gift['bank'] }}"
                        loading="lazy"
                    >
                    <p class="gift-card__bank">{{ $gift['bank'] }}</p>
                    <p class="gift-card__number">{{ $gift['number'] }}</p>
                    <p class="gift-card__holder">a.n. {{ $gift['holder'] }}</p>
                    <button
                        class="button button--primary"
                        type="button"
                        data-number="{{ $gift['number'] }}"
                        x-on:click="copyGiftNumber($el.dataset.number).then((success) => { copied = success; copyError = !success; if (success) window.setTimeout(() => copied = false, 2000); })"
                    >
                        <span x-show="!copied">Salin nomor</span>
                        <span x-show="copied">Tersalin</span>
                    </button>
                    <p class="form-error" x-show="copyError" role="status">Nomor tidak dapat disalin. Silakan salin manual.</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
