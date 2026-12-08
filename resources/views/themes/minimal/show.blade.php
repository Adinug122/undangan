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
        $heroImage = $gallery[0] ?? $coverImage;
        $featureImage = $coverImage ?: ($gallery[0] ?? null);
        $events = $dataUndangan['events'];
        $gifts = $dataUndangan['gifts'];
        $weddingDate = $dataUndangan['weddingDate'] ?: '';
        $city = $dataUndangan['city'] ?: '';
        $brideInitial = mb_substr($brideNick, 0, 1);
        $groomInitial = mb_substr($groomNick, 0, 1);
        $monogram = $brideInitial.' & '.$groomInitial;
        $openingText = filled($dataUndangan['opening'])
            ? $dataUndangan['opening']
            : 'Dengan penuh rasa syukur dan kebahagiaan, kami mengundang Anda untuk menjadi bagian dari hari istimewa kami. Doa dan restu Anda adalah hadiah terindah bagi kami.';
        $closingText = filled($dataUndangan['closing'])
            ? $dataUndangan['closing']
            : 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.';
        $quote = trim((string) $dataUndangan['quote']);
        $quoteSource = trim((string) $dataUndangan['quoteSource']);
        $parentsText = function (string $text, string $prefix): string {
            $text = trim($text);

            if ($text === '') {
                return '';
            }

            return preg_match('/^(putra|putri|anak)\b/i', $text) === 1
                ? $text
                : $prefix.' dari '.$text;
        };
        $brideParents = $parentsText((string) $bride['parents'], 'Putri');
        $groomParents = $parentsText((string) $groom['parents'], 'Putra');
        $dove = asset('img/minimal/dove.svg');
    @endphp

    <script>document.documentElement.classList.add('minimal-js');</script>

    <nav class="minimal-nav" x-show="opened" x-cloak x-transition.opacity.duration.500ms aria-label="Navigasi undangan">
        <a class="minimal-nav__brand" href="#beranda" aria-label="Kembali ke atas">{{ $brideInitial }}{{ $groomInitial }}</a>
        <div class="minimal-nav__links">
            <a href="#dengan-cinta">Dengan Cinta</a>
            <a href="#mempelai">Mempelai</a>
            <a href="#acara">Acara</a>
            <a href="#galeri">Galeri</a>
        </div>
        <a class="minimal-nav__cta" href="#ucapan">RSVP</a>
    </nav>

    <section class="cover minimal-cover" x-show="!opened" x-transition.opacity.duration.700ms aria-label="Sampul undangan">
        <span class="minimal-cover__halo" aria-hidden="true"></span>

        <div class="minimal-doves" aria-hidden="true">
            <span class="minimal-dove minimal-dove--one" style="--dove-delay: .35s">
                <img src="{{ $dove }}" alt="">
            </span>
            <span class="minimal-dove minimal-dove--two" style="--dove-delay: .6s">
                <img src="{{ $dove }}" alt="">
            </span>
            <span class="minimal-dove minimal-dove--three" style="--dove-delay: .85s">
                <img src="{{ $dove }}" alt="">
            </span>
            <span class="minimal-dove minimal-dove--four" style="--dove-delay: 1.05s">
                <img src="{{ $dove }}" alt="">
            </span>
        </div>

        <div class="minimal-cover__inner">
            <div class="minimal-cover__arch">
                @if ($coverImage)
                    <img src="{{ $coverImage }}" alt="Foto {{ $coupleNames }}" fetchpriority="high">
                @else
                    <span class="minimal-cover__monogram">
                        {{ $brideInitial }}<em>&amp;</em>{{ $groomInitial }}
                    </span>
                @endif
            </div>

            <p class="minimal-overline minimal-cover__overline">The Wedding Of</p>
            <h1 class="minimal-cover__names">
                {{ $brideNick }} <em>&amp;</em> {{ $groomNick }}
            </h1>

            @if ($weddingDate)
                <p class="minimal-cover__date">{{ $weddingDate }}</p>
            @endif

            <div class="minimal-divider" aria-hidden="true">
                <span></span>
                <img src="{{ $dove }}" alt="">
                <span></span>
            </div>

            <p class="minimal-cover__guest">
                Kepada Yth.<br>
                <strong>{{ $namaTamu }}</strong>
            </p>

            <button class="minimal-btn minimal-btn--solid" type="button" x-on:click="openInvitation()">
                <span>Buka Undangan</span>
                <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
                    <path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <p class="minimal-cover__hint">Dengan penuh cinta, kami menantikan kehadiran Anda</p>
        </div>
    </section>

    @include('themes.partials.music')

    <section class="minimal-hero{{ $heroImage ? '' : ' minimal-hero--plain' }}" id="beranda">
        @if ($heroImage)
            <img class="minimal-hero__image" src="{{ $heroImage }}" alt="Foto {{ $coupleNames }}">
            <span class="minimal-hero__shade" aria-hidden="true"></span>
        @else
            <span class="minimal-hero__texture" aria-hidden="true"></span>
        @endif

        <span class="minimal-hero__ring minimal-hero__ring--one" aria-hidden="true"></span>
        <span class="minimal-hero__ring minimal-hero__ring--two" aria-hidden="true"></span>

        <div class="minimal-hero__content">
            <p class="minimal-overline minimal-hero__overline">We Are Getting Married</p>
            <h2 class="minimal-hero__names">
                {{ $brideNick }} <em>&amp;</em> {{ $groomNick }}
            </h2>
            <p class="minimal-hero__meta">
                @if ($weddingDate){{ $weddingDate }}@endif
                @if ($weddingDate && $city) &middot; @endif
                @if ($city){{ $city }}@endif
            </p>
            <p class="minimal-hero__invite">
                Sebuah cerita tentang dua hati yang memilih untuk melangkah bersama, dan kami ingin Anda menjadi bagian dari momen istimewa ini.
            </p>
            <a class="minimal-scroll" href="#dengan-cinta" aria-label="Gulir ke bagian dengan cinta">
                <span>Scroll</span>
                <i aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <section class="minimal-intro{{ $featureImage ? '' : ' minimal-intro--solo' }}" id="dengan-cinta">
        @if ($featureImage)
            <div class="minimal-intro__media" data-reveal>
                <figure class="minimal-intro__photo">
                    <img src="{{ $featureImage }}" alt="Foto {{ $coupleNames }}" loading="lazy">
                </figure>
                <span class="minimal-intro__index" aria-hidden="true">01</span>
                <img class="minimal-intro__dove" src="{{ $dove }}" alt="" aria-hidden="true">
            </div>
        @endif

        <div class="minimal-intro__body" data-reveal>
            <p class="minimal-overline">Dengan Cinta</p>
            <h2 class="minimal-heading">Dua hati,<br><em>satu tujuan</em></h2>
            <p class="minimal-intro__text">{{ $openingText }}</p>

            <div class="minimal-intro__signature" aria-hidden="true">
                <span></span>
                {{ $monogram }}
                <span></span>
            </div>
        </div>
    </section>

    <section class="minimal-couple" id="mempelai">
        <header class="minimal-head" data-reveal>
            <span class="minimal-head__index">02</span>
            <p class="minimal-overline">Bride &amp; Groom</p>
            <h2 class="minimal-heading">Kedua <em>Mempelai</em></h2>
            <p class="minimal-head__sub">Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami.</p>
        </header>

        <div class="minimal-couple__grid">
            <article class="minimal-person" data-reveal>
                <div class="minimal-person__photo">
                    @if ($bride['photo'])
                        <img src="{{ $bride['photo'] }}" alt="Foto {{ $brideName }}" loading="lazy">
                    @else
                        <span class="minimal-person__monogram">{{ $brideInitial }}</span>
                    @endif
                </div>
                <p class="minimal-person__role">Mempelai Wanita</p>
                <h3 class="minimal-person__name">{{ $brideName }}</h3>
                @if ($brideParents !== '')
                    <p class="minimal-person__parents">{{ $brideParents }}</p>
                @endif
            </article>

            <div class="minimal-couple__amp" aria-hidden="true">&amp;</div>

            <article class="minimal-person" data-reveal>
                <div class="minimal-person__photo">
                    @if ($groom['photo'])
                        <img src="{{ $groom['photo'] }}" alt="Foto {{ $groomName }}" loading="lazy">
                    @else
                        <span class="minimal-person__monogram">{{ $groomInitial }}</span>
                    @endif
                </div>
                <p class="minimal-person__role">Mempelai Pria</p>
                <h3 class="minimal-person__name">{{ $groomName }}</h3>
                @if ($groomParents !== '')
                    <p class="minimal-person__parents">{{ $groomParents }}</p>
                @endif
            </article>
        </div>
    </section>

    <section class="minimal-save" id="acara">
        <span class="minimal-save__glow" aria-hidden="true"></span>

        <header class="minimal-head minimal-head--light" data-reveal>
            <span class="minimal-head__index">03</span>
            <p class="minimal-overline">Save The Date</p>
            <h2 class="minimal-heading">Hari yang kami <em>nantikan</em></h2>
            @if ($weddingDate)
                <p class="minimal-head__sub">{{ $weddingDate }}</p>
            @endif
        </header>

        @if ($dataUndangan['akadAt'])
            <div class="minimal-countdown" role="timer" aria-label="Hitung mundur menuju hari bahagia">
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
        @endif

        @if (count($events) > 0)
            <div class="minimal-events">
                @foreach ($events as $event)
                    <article class="minimal-event" data-reveal style="--reveal-delay: {{ $loop->index * 0.12 }}s">
                        <span class="minimal-event__count" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="minimal-event__name">{{ $event['name'] }}</p>
                        <h3 class="minimal-event__date">{{ $event['formattedDate'] }}</h3>
                        <p class="minimal-event__time">Pukul {{ $event['start'] }} WIB</p>

                        @if (filled($event['place']))
                            <p class="minimal-event__place">{{ $event['place'] }}</p>
                        @endif
                        @if (filled($event['address']))
                            <p class="minimal-event__address">{{ $event['address'] }}</p>
                        @endif

                        <div class="minimal-event__actions">
                            @if ($event['maps'])
                                <a class="minimal-btn minimal-btn--solid" href="{{ $event['maps'] }}" target="_blank" rel="noopener noreferrer">
                                    Lihat Lokasi
                                </a>
                            @endif
                            <a class="minimal-btn minimal-btn--quiet" href="{{ $event['calendarUrl'] }}" target="_blank" rel="noopener noreferrer">
                                Simpan Kalender
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="minimal-save__note">Detail waktu dan tempat acara akan segera kami informasikan.</p>
        @endif

        @if (count($events) > 0)
            <p class="minimal-save__note">Mohon hadir 15 menit sebelum acara dimulai. Terima kasih atas doa dan restu Anda.</p>
        @endif
    </section>

    @if (count($gallery) > 0)
        <section class="minimal-gallery" id="galeri">
            <header class="minimal-head" data-reveal>
                <span class="minimal-head__index">04</span>
                <p class="minimal-overline">Our Gallery</p>
                <h2 class="minimal-heading">Momen <em>kebahagiaan</em></h2>
                <p class="minimal-head__sub">Potret kecil dari perjalanan kami, untuk Anda kenang bersama.</p>
            </header>

            <div class="minimal-gallery__grid{{ count($gallery) === 1 ? ' minimal-gallery__grid--single' : '' }}{{ count($gallery) >= 3 ? ' minimal-gallery__grid--many' : '' }}">
                @foreach ($gallery as $index => $image)
                    <button
                        class="minimal-gallery__item"
                        type="button"
                        data-image="{{ $image }}"
                        x-on:click="lightbox = $el.dataset.image"
                        aria-label="Perbesar foto {{ $index + 1 }}"
                        data-reveal
                        style="--reveal-delay: {{ $index * 0.08 }}s"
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

    @if ($quote !== '')
        <section class="minimal-quote-band">
            <img class="minimal-quote-band__dove" src="{{ $dove }}" alt="" aria-hidden="true">
            <p class="minimal-overline">Sebuah Pesan</p>
            <blockquote data-reveal>
                <span aria-hidden="true">&ldquo;</span>
                {{ $quote }}
            </blockquote>
            @if ($quoteSource !== '')
                <cite>{{ $quoteSource }}</cite>
            @endif
        </section>
    @endif

    <section class="minimal-gift" id="hadiah">
        <header class="minimal-head" data-reveal>
            <span class="minimal-head__index">05</span>
            <p class="minimal-overline">Wedding Gift</p>
            <h2 class="minimal-heading">Tanda <em>kasih</em></h2>
            <p class="minimal-head__sub">
                Doa restu Anda adalah hadiah terbaik. Namun jika Anda berkenan memberi tanda kasih, kami sediakan kanal berikut.
            </p>
        </header>

        @if (count($gifts) > 0)
            <div class="minimal-gifts">
                @foreach ($gifts as $gift)
                    <article class="minimal-giftcard" x-data="{ copied: false, copyError: false }" data-reveal style="--reveal-delay: {{ $loop->index * 0.12 }}s">
                        <img
                            class="minimal-giftcard__logo"
                            src="{{ $gift['logo'] }}"
                            alt="Logo {{ $gift['bank'] }}"
                            loading="lazy"
                        >
                        <p class="minimal-giftcard__bank">{{ $gift['bank'] }}</p>
                        <p class="minimal-giftcard__number">{{ $gift['number'] }}</p>
                        <p class="minimal-giftcard__holder">a.n. {{ $gift['holder'] }}</p>
                        <button
                            class="minimal-btn minimal-btn--solid minimal-giftcard__button"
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
            <p class="minimal-gift__thanks">Terima kasih atas doa dan restu yang Anda berikan.</p>
        @endif
    </section>

    @include('themes.partials.wishes')

    <section class="minimal-closing" id="penutup">
        @if ($featureImage)
            <img class="minimal-closing__bg" src="{{ $featureImage }}" alt="" loading="lazy">
        @endif
        <span class="minimal-closing__shade" aria-hidden="true"></span>

        <span class="minimal-closing__dove minimal-closing__dove--left" aria-hidden="true">
            <img src="{{ $dove }}" alt="">
        </span>
        <span class="minimal-closing__dove minimal-closing__dove--right" aria-hidden="true">
            <img src="{{ $dove }}" alt="">
        </span>

        <div class="minimal-closing__content" data-reveal>
            <p class="minimal-overline minimal-overline--light">Terima Kasih</p>
            <h2 class="minimal-closing__names">{{ $brideNick }} <em>&amp;</em> {{ $groomNick }}</h2>

            <div class="minimal-divider minimal-divider--light" aria-hidden="true">
                <span></span>
                <img src="{{ $dove }}" alt="">
                <span></span>
            </div>

            <p class="minimal-closing__text">{{ $closingText }}</p>
            <p class="minimal-closing__salam">Wassalamu'alaikum warahmatullahi wabarakatuh</p>

            <div class="minimal-closing__footer">
                <span>The Wedding Of {{ $coupleNames }}</span>
                @if ($weddingDate)
                    <span>{{ $weddingDate }}</span>
                @endif
            </div>
        </div>
    </section>
    <script>
        (() => {
            const items = document.querySelectorAll(
                '.theme-minimal [data-reveal], .theme-minimal .wishes .section-heading, .theme-minimal .wishes-form'
            );

            if (!items.length) {
                return;
            }

            if (!('IntersectionObserver' in window)) {
                items.forEach((item) => item.classList.add('is-revealed'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -7% 0px' });

            items.forEach((item) => {
                if (item.getBoundingClientRect().top < window.innerHeight * 0.92) {
                    item.classList.add('is-revealed');
                    return;
                }

                observer.observe(item);
            });
        })();
    </script>
@endsection
