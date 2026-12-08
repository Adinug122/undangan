@if (filled($dataUndangan['bride']['name']) || filled($dataUndangan['groom']['name']))
    <section class="section couple" id="mempelai">
        <div class="section-heading">
            <p class="eyebrow">Mempelai</p>
            <h2>Dua hati, satu tujuan</h2>
        </div>
        <div class="couple__grid">
            @foreach ([
                ['person' => $dataUndangan['bride'], 'role' => 'Mempelai wanita'],
                ['person' => $dataUndangan['groom'], 'role' => 'Mempelai pria'],
            ] as $item)
                <article class="person-card">
                    @if ($item['person']['photo'])
                        <img
                            class="person-card__photo"
                            src="{{ $item['person']['photo'] }}"
                            alt="Foto {{ $item['person']['name'] }}"
                            loading="lazy"
                        >
                    @endif
                    <p class="eyebrow">{{ $item['role'] }}</p>
                    <h3>{{ $item['person']['name'] }}</h3>
                    @if (filled($item['person']['parents']))
                        <p class="person-card__parents">{{ $item['person']['parents'] }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
