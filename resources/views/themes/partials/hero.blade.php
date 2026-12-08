<section class="hero section" id="beranda">
    <p class="eyebrow">Dengan penuh rasa syukur</p>
    <h2>The Wedding Of<br><span>{{ $dataUndangan['bride']['nick'] }} &amp; {{ $dataUndangan['groom']['nick'] }}</span></h2>
    @if ($dataUndangan['weddingDate'])
        <p class="hero__date">{{ $dataUndangan['weddingDate'] }}</p>
    @endif
    @if ($dataUndangan['city'])
        <p class="hero__location">{{ $dataUndangan['city'] }}</p>
    @endif

    @if ($dataUndangan['akadAt'])
        <div class="countdown" aria-label="Hitung mundur menuju akad">
            <p class="eyebrow">Menuju hari bahagia</p>
            <div class="countdown__grid" role="timer">
                <div><strong x-text="countdown.days"></strong><span>Hari</span></div>
                <div><strong x-text="String(countdown.hours).padStart(2, '0')"></strong><span>Jam</span></div>
                <div><strong x-text="String(countdown.minutes).padStart(2, '0')"></strong><span>Menit</span></div>
                <div><strong x-text="String(countdown.seconds).padStart(2, '0')"></strong><span>Detik</span></div>
            </div>
        </div>
    @endif
</section>
