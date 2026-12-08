<section class="cover" x-show="!opened" x-transition.opacity.duration.700ms x-cloak aria-label="Sampul undangan">
    @if ($dataUndangan['cover'])
        <img class="cover__image" src="{{ $dataUndangan['cover'] }}" alt="" fetchpriority="high">
    @endif
    <div class="cover__shade"></div>
    <div class="cover__content">
        <p class="eyebrow">The Wedding Of</p>
        <h1>{{ $dataUndangan['bride']['nick'] }} <span>&amp;</span> {{ $dataUndangan['groom']['nick'] }}</h1>
        @if ($dataUndangan['weddingDate'])
            <p class="cover__date">{{ $dataUndangan['weddingDate'] }}</p>
        @endif
        <p class="cover__guest">Kepada Yth. {{ $namaTamu }}</p>
        <button class="button button--light" type="button" x-on:click="openInvitation()">
            Buka Undangan
        </button>
    </div>
</section>
