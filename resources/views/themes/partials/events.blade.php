@if (count($dataUndangan['events']) > 0)
    <section class="section events" id="acara">
        <div class="section-heading">
            <p class="eyebrow">Rangkaian acara</p>
            <h2>Waktu dan tempat</h2>
        </div>
        <div class="events__grid">
            @foreach ($dataUndangan['events'] as $event)
                <article class="event-card">
                    <p class="eyebrow">{{ $event['name'] }}</p>
                    <h3>{{ $event['formattedDate'] }}</h3>
                    <p class="event-card__time">Pukul {{ $event['start'] }} WIB</p>
                    @if (filled($event['place']))
                        <p class="event-card__place">{{ $event['place'] }}</p>
                    @endif
                    @if (filled($event['address']))
                        <p class="event-card__address">{{ $event['address'] }}</p>
                    @endif
                    <div class="event-card__actions">
                        @if ($event['maps'])
                            <a class="button button--primary" href="{{ $event['maps'] }}" target="_blank" rel="noopener noreferrer">
                                Buka Peta
                            </a>
                        @endif
                        <a class="button button--quiet" href="{{ $event['calendarUrl'] }}" target="_blank" rel="noopener noreferrer">
                            Simpan ke Kalender
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
