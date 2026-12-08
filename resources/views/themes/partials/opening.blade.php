@if (filled($dataUndangan['opening']) || filled($dataUndangan['quote']) || filled($dataUndangan['quoteSource']))
    <section class="section opening">
        <p class="eyebrow">Assalamu'alaikum warahmatullahi wabarakatuh</p>
        @if (filled($dataUndangan['opening']))
            <p class="opening__text">{{ $dataUndangan['opening'] }}</p>
        @endif
        @if (filled($dataUndangan['quote']))
            <blockquote>{{ $dataUndangan['quote'] }}</blockquote>
        @endif
        @if (filled($dataUndangan['quoteSource']))
            <p class="opening__source">{{ $dataUndangan['quoteSource'] }}</p>
        @endif
    </section>
@endif
