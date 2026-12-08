@if (filled($dataUndangan['closing']) || filled($dataUndangan['bride']['name']) || filled($dataUndangan['groom']['name']))
    <section class="section closing">
        <p class="eyebrow">Terima kasih</p>
        @if (filled($dataUndangan['closing']))
            <p class="closing__text">{{ $dataUndangan['closing'] }}</p>
        @endif
        <h2>{{ $dataUndangan['bride']['nick'] }} <span>&amp;</span> {{ $dataUndangan['groom']['nick'] }}</h2>
        <p class="closing__salutation">Wassalamu'alaikum warahmatullahi wabarakatuh</p>
    </section>
@endif
