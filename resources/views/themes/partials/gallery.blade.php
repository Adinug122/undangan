@if (count($dataUndangan['gallery']) > 0)
    <section class="section gallery" id="galeri">
        <div class="section-heading">
            <p class="eyebrow">Potret kebahagiaan</p>
            <h2>Galeri</h2>
        </div>
        <div class="gallery__grid">
            @foreach ($dataUndangan['gallery'] as $index => $image)
                <button
                    class="gallery__item"
                    type="button"
                    data-image="{{ $image }}"
                    x-on:click="lightbox = $el.dataset.image"
                    aria-label="Perbesar foto {{ $index + 1 }}"
                >
                    <img src="{{ $image }}" alt="Foto galeri {{ $index + 1 }}" loading="lazy">
                </button>
            @endforeach
        </div>
        <div
            class="lightbox"
            x-show="lightbox"
            x-cloak
            x-transition.opacity
            x-on:click.self="lightbox = null"
            role="dialog"
            aria-modal="true"
            aria-label="Tampilan foto galeri"
        >
            <button class="lightbox__close" type="button" x-on:click="lightbox = null" aria-label="Tutup foto">&times;</button>
            <img x-bind:src="lightbox" alt="Foto galeri diperbesar">
        </div>
    </section>
@endif
