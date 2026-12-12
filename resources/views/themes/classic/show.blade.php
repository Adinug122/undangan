@extends('themes.layouts.invitation')

@section('content')
    @php
        $bride = $dataUndangan['bride'];
        $groom = $dataUndangan['groom'];
        $brideNick = filled($bride['nick']) ? $bride['nick'] : 'Mempelai Wanita';
        $groomNick = filled($groom['nick']) ? $groom['nick'] : 'Mempelai Pria';
        $brideName = filled($bride['name']) ? $bride['name'] : $brideNick;
        $groomName = filled($groom['name']) ? $groom['name'] : $groomNick;
        $coupleNames = $brideNick.' & '.$groomNick;
        $coverImage = $dataUndangan['cover'] ?: ($bride['photo'] ?: ($groom['photo'] ?: null));
        $gallery = $dataUndangan['gallery'];
        $featureImage = $coverImage ?: ($gallery[0] ?? null);
        $events = $dataUndangan['events'];
        $weddingDate = $dataUndangan['weddingDate'] ?: '';
        $openingText = filled($dataUndangan['opening'])
            ? $dataUndangan['opening']
            : 'Dengan penuh rasa syukur dan kebahagiaan, kami mengundang Anda untuk menjadi bagian dari hari istimewa kami. Doa dan restu Anda adalah hadiah terindah bagi kami.';
        $closingText = filled($dataUndangan['closing'])
            ? $dataUndangan['closing']
            : 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.';
        $storyDate = $weddingDate ?: 'hari bahagia kami';
        $parentsText = function (string $text, string $prefix): string {
            $text = trim($text);

            if ($text === '') {
                return '';
            }

            return preg_match('/^(putra|putri|anak)\b/i', $text) === 1
                ? $text
                : $prefix.' dari '.$text;
        };
        $instagramUrl = function (mixed $handle): ?string {
            if (! is_string($handle) || trim($handle) === '') {
                return null;
            }

            $handle = trim($handle);

            return preg_match('/^https?:\/\//i', $handle) === 1
                ? $handle
                : 'https://instagram.com/'.ltrim($handle, '@');
        };
        $groomParents = $parentsText((string) $groom['parents'], 'Putra');
        $brideParents = $parentsText((string) $bride['parents'], 'Putri');
        $groomInstagram = $instagramUrl($groom['ig']);
        $brideInstagram = $instagramUrl($bride['ig']);
    @endphp

    <section class="cover classic-cover" x-show="!opened" x-transition.opacity.duration.700ms aria-label="Sampul undangan">
        <div class="classic-floral classic-floral--tl" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--tr" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--bl" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--br" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <div class="classic-cover__inner">
            <div class="classic-arch classic-arch--cover">
                @if ($coverImage)
                    <img src="{{ $coverImage }}" alt="Foto {{ $coupleNames }}" fetchpriority="high">
                @else
                    <span class="classic-arch__monogram">
                        {{ mb_substr($brideNick, 0, 1) }}<span>&amp;</span>{{ mb_substr($groomNick, 0, 1) }}
                    </span>
                @endif
            </div>

            <p class="classic-overline">The Wedding Of</p>
            <h1 class="classic-script classic-script--cover">
                {{ $brideNick }} <span>&amp;</span> {{ $groomNick }}
            </h1>

            <div class="classic-divider classic-divider--cover" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
            </div>

            @if ($weddingDate)
                <p class="classic-cover__date">{{ $weddingDate }}</p>
            @endif

            <p class="classic-cover__guest">
                Kepada Yth.<br>
                <strong>{{ $namaTamu }}</strong>
            </p>

            <button class="classic-button classic-button--navy" type="button" x-on:click="openInvitation()">
                Buka Undangan
            </button>
        </div>
    </section>

    @include('themes.partials.music')

    <section class="classic-hero" id="beranda" data-aos="fade-up">
        <div class="classic-floral classic-floral--tl classic-floral--soft" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--tr classic-floral--soft" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <div class="classic-hero__inner">
            <p class="classic-overline">The Wedding Of</p>
            <h2 class="classic-script classic-script--xl">
                {{ $brideNick }} <span>&amp;</span> {{ $groomNick }}
            </h2>

            <div class="classic-divider" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
            </div>

            @if ($weddingDate)
                <p class="classic-hero__date">{{ $weddingDate }}</p>
            @endif
            @if (filled($dataUndangan['city']))
                <p class="classic-hero__city">{{ $dataUndangan['city'] }}</p>
            @endif

            <a class="classic-scroll" href="#dengan-cinta">
                <span>Scroll</span>
                <i aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <section class="classic-withlove" id="dengan-cinta" data-aos="fade-up" data-aos-delay="100">
        @if ($featureImage)
            <figure class="classic-photo">
                <img src="{{ $featureImage }}" alt="Foto {{ $coupleNames }}" loading="lazy">
            </figure>
        @endif

        <div class="classic-withlove__body">
            <h2 class="classic-section-title">With Love</h2>
            <div class="classic-divider classic-divider--small" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
            </div>
            <p class="classic-body-text">{{ $openingText }}</p>
        </div>
    </section>

    <section class="classic-couple" id="mempelai" data-aos="fade-up" data-aos-delay="200">
        <h2 class="classic-section-title">Bride &amp; Groom</h2>

        <div class="classic-couple__frame">
            <p class="classic-script classic-couple__intro">The Bride &amp; Groom</p>

            <article class="classic-person">
                <div class="classic-arch classic-arch--portrait">
                    @if ($groom['photo'])
                        <img src="{{ $groom['photo'] }}" alt="Foto {{ $groomName }}" loading="lazy">
                    @else
                        <span class="classic-arch__monogram">{{ mb_substr($groomNick, 0, 1) }}</span>
                    @endif
                </div>
                <p class="classic-person__role">The Groom</p>
                <h3 class="classic-person__name">{{ $groomName }}</h3>
                @if ($groomParents !== '')
                    <p class="classic-person__parents">{{ $groomParents }}</p>
                @endif
                @if ($groomInstagram)
                    <a class="classic-button classic-button--outline" href="{{ $groomInstagram }}" target="_blank" rel="noopener noreferrer">
                        Instagram
                    </a>
                @endif
            </article>

            <div class="classic-amp" aria-hidden="true">&amp;</div>

            <article class="classic-person">
                <div class="classic-arch classic-arch--portrait">
                    @if ($bride['photo'])
                        <img src="{{ $bride['photo'] }}" alt="Foto {{ $brideName }}" loading="lazy">
                    @else
                        <span class="classic-arch__monogram">{{ mb_substr($brideNick, 0, 1) }}</span>
                    @endif
                </div>
                <p class="classic-person__role">The Bride</p>
                <h3 class="classic-person__name">{{ $brideName }}</h3>
                @if ($brideParents !== '')
                    <p class="classic-person__parents">{{ $brideParents }}</p>
                @endif
                @if ($brideInstagram)
                    <a class="classic-button classic-button--outline" href="{{ $brideInstagram }}" target="_blank" rel="noopener noreferrer">
                        Instagram
                    </a>
                @endif
            </article>
        </div>
    </section>

    <section class="classic-save" id="acara" data-aos="fade-up" data-aos-delay="300">
        <div class="classic-floral classic-floral--tl classic-floral--light" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--tr classic-floral--light" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <div class="classic-save__head">
            <h2 class="classic-save__title">Save the Date</h2>
            @if ($weddingDate)
                <p class="classic-save__intro">{{ $weddingDate }}</p>
            @endif
        </div>

        <div class="classic-countdown" role="timer" aria-label="Hitung mundur menuju hari bahagia">
            <div>
                <strong x-text="countdown.days"></strong>
                <span>Hari</span>
            </div>
            <div>
                <strong x-text="String(countdown.hours).padStart(2, '0')"></strong>
                <span>Jam</span>
            </div>
            <div>
                <strong x-text="String(countdown.minutes).padStart(2, '0')"></strong>
                <span>Menit</span>
            </div>
            <div>
                <strong x-text="String(countdown.seconds).padStart(2, '0')"></strong>
                <span>Detik</span>
            </div>
        </div>

        @if (count($events) > 0)
            <div class="classic-events">
                @foreach ($events as $event)
                    <article class="classic-event">
                        <div class="classic-event__floral" aria-hidden="true">
                            <img src="{{ asset('img/classic/floral-wreath.svg') }}" alt="">
                        </div>

                        <p class="classic-event__name">{{ $event['name'] }}</p>
                        <p class="classic-event__note">{{ $event['note'] }}</p>
                        <p class="classic-event__date">{{ $event['formattedDate'] }}</p>
                        <p class="classic-event__time">Pukul {{ $event['start'] }} WIB</p>

                        @if (filled($event['place']))
                            <p class="classic-event__place">{{ $event['place'] }}</p>
                        @endif
                        @if (filled($event['address']))
                            <p class="classic-event__address">{{ $event['address'] }}</p>
                        @endif

                        <div class="classic-event__actions">
                            @if ($event['maps'])
                                <a class="classic-button classic-button--navy" href="{{ $event['maps'] }}" target="_blank" rel="noopener noreferrer">
                                    Lihat Lokasi
                                </a>
                            @endif
                            <a class="classic-button classic-button--outline" href="{{ $event['calendarUrl'] }}" target="_blank" rel="noopener noreferrer">
                                Simpan Kalender
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="classic-event classic-event--empty">
                <p class="classic-event__name">Our Special Day</p>
                <p class="classic-event__note">Detail waktu dan tempat acara akan segera kami informasikan.</p>
            </div>
        @endif

        <div class="classic-addinfo" x-data="{ open: false }">
            <button
                class="classic-addinfo__toggle"
                type="button"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open"
            >
                Add Information
            </button>
            <div class="classic-addinfo__panel" x-show="open" x-transition.opacity x-cloak>
                <p>
                    Acara akan dilaksanakan di
                    {{ filled($dataUndangan['city']) ? $dataUndangan['city'] : 'lokasi yang akan kami informasikan' }}.
                    Mohon hadir 15 menit sebelum acara dimulai.
                </p>
                <p>Untuk konfirmasi kehadiran dan ucapan, silakan isi formulir di bagian bawah undangan ini.</p>
            </div>
        </div>
    </section>

    @if (count($gallery) > 0)
        <section class="classic-gallery" id="galeri" data-aos="fade-up" data-aos-delay="400">
            <h2 class="classic-section-title">Our Gallery</h2>
            <div class="classic-divider" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
            </div>

            <div class="classic-gallery__feature">
                <button
                    class="classic-gallery__item"
                    type="button"
                    data-image="{{ $gallery[0] }}"
                    x-on:click="lightbox = $el.dataset.image"
                    aria-label="Perbesar foto 1"
                >
                    <img src="{{ $gallery[0] }}" alt="Foto galeri 1" loading="lazy">
                </button>
            </div>

            @if (count($gallery) > 1)
                <div class="classic-gallery__masonry">
                    @foreach (array_slice($gallery, 1) as $index => $image)
                        <button
                            class="classic-gallery__item"
                            type="button"
                            data-image="{{ $image }}"
                            x-on:click="lightbox = $el.dataset.image"
                            aria-label="Perbesar foto {{ $index + 2 }}"
                        >
                            <img src="{{ $image }}" alt="Foto galeri {{ $index + 2 }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif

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

    <section class="classic-story" id="cerita" data-aos="fade-up" data-aos-delay="500">
        <div class="classic-floral classic-floral--tl classic-floral--soft" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <h2 class="classic-section-title">Love Story</h2>
        <div class="classic-divider" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
        </div>

        <div class="classic-story__frame">
            <div class="classic-story__floral" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-wreath.svg') }}" alt="">
            </div>
            <p class="classic-story__quote">{{ filled($dataUndangan['quote']) ? $dataUndangan['quote'] : 'Dua hati, satu tujuan, selamanya.' }}</p>
            @if (filled($dataUndangan['quoteSource']))
                <cite class="classic-story__source">{{ $dataUndangan['quoteSource'] }}</cite>
            @endif
        </div>

        <ol class="classic-timeline">
            <li>
                <span class="classic-timeline__dot" aria-hidden="true"></span>
                <h3>First Meet</h3>
                <p>Pertemuan pertama {{ $brideNick }} dan {{ $groomNick }} menjadi awal dari cerita yang tumbuh tanpa terasa.</p>
            </li>
            <li>
                <span class="classic-timeline__dot" aria-hidden="true"></span>
                <h3>Relationship</h3>
                <p>Dari obrolan sederhana, kami belajar saling memahami, mendukung, dan menemukan rumah pada satu sama lain.</p>
            </li>
            <li>
                <span class="classic-timeline__dot" aria-hidden="true"></span>
                <h3>Married</h3>
                <p>Dengan doa dan restu keluarga, kami memantapkan hati untuk melangkah bersama pada {{ $storyDate }}.</p>
            </li>
        </ol>
    </section>

    <section class="classic-gift" id="hadiah" data-aos="fade-up" data-aos-delay="600">
        <div class="classic-floral classic-floral--tl classic-floral--soft" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--tr classic-floral--soft" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <h2 class="classic-section-title">Wedding Gift</h2>
        <div class="classic-divider" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
        </div>

        <div class="classic-gift__frame" x-data="{ open: false }">
            <div class="classic-gift__floral" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-wreath.svg') }}" alt="">
            </div>

            <p class="classic-gift__text">
                Doa restu Anda adalah hadiah terbaik. Namun jika Anda ingin memberikan tanda kasih,
                Anda dapat mengirimkannya melalui:
            </p>

            @if (count($dataUndangan['gifts']) > 0)
                <button
                    class="classic-button classic-button--navy"
                    type="button"
                    x-on:click="open = ! open"
                    x-bind:aria-expanded="open"
                >
                    Kirim Hadiah
                </button>

                <div class="classic-gift__accounts" x-show="open" x-transition.opacity x-cloak>
                    @foreach ($dataUndangan['gifts'] as $gift)
                        <article class="classic-giftcard" x-data="{ copied: false, copyError: false }">
                            <img
                                class="classic-giftcard__logo"
                                src="{{ $gift['logo'] }}"
                                alt="Logo {{ $gift['bank'] }}"
                                loading="lazy"
                            >
                            <p class="classic-giftcard__bank">{{ $gift['bank'] }}</p>
                            <p class="classic-giftcard__number">{{ $gift['number'] }}</p>
                            <p class="classic-giftcard__holder">a.n. {{ $gift['holder'] }}</p>
                            <button
                                class="classic-button classic-button--outline"
                                type="button"
                                data-number="{{ $gift['number'] }}"
                                x-on:click="copyGiftNumber($el.dataset.number).then((success) => { copied = success; copyError = ! success; if (success) window.setTimeout(() => copied = false, 2000); })"
                            >
                                <span x-show="! copied">Salin Nomor</span>
                                <span x-show="copied">Tersalin</span>
                            </button>
                            <p class="form-error" x-show="copyError" role="status">Nomor tidak dapat disalin. Silakan salin manual.</p>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="classic-gift__thanks">Terima kasih atas doa dan restu yang Anda berikan.</p>
            @endif
        </div>
    </section>

    @include('themes.partials.wishes')

    <section class="classic-closing" id="penutup" data-aos="fade-up" data-aos-delay="700">
        @if ($featureImage)
            <img class="classic-closing__bg" src="{{ $featureImage }}" alt="" loading="lazy">
        @endif
        <div class="classic-closing__shade" aria-hidden="true"></div>

        <div class="classic-floral classic-floral--tl classic-floral--light" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>
        <div class="classic-floral classic-floral--br classic-floral--light" aria-hidden="true">
            <img src="{{ asset('img/classic/floral-corner.svg') }}" alt="">
        </div>

        <div class="classic-closing__content">
            <p class="classic-overline">The Wedding Of</p>
            <h2 class="classic-script classic-script--lg">
                {{ $brideNick }} <span>&amp;</span> {{ $groomNick }}
            </h2>

            <div class="classic-divider classic-divider--light" aria-hidden="true">
                <img src="{{ asset('img/classic/floral-divider.svg') }}" alt="">
            </div>

            <p class="classic-closing__text">{{ $closingText }}</p>
            <p class="classic-closing__salam">Wassalamu'alaikum warahmatullahi wabarakatuh</p>

            <div class="classic-closing__footer">
                <p class="classic-script">{{ $brideNick }} &amp; {{ $groomNick }}</p>
                @if ($weddingDate)
                    <p class="classic-closing__date">{{ $weddingDate }}</p>
                @endif
            </div>
        </div>
    </section>
@endsection
