<!doctype html>
@php
    $temaTigaDimensi = in_array($tema, ['undangan-jawa', 'wayang', 'undangan-reality'], true);
    $temaJawa = in_array($tema, ['undangan-jawa', 'wayang'], true);
@endphp
<html lang="id" @if ($temaTigaDimensi) class="locked" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="{{ $deskripsiMeta }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $judulMeta }}">
    <meta property="og:description" content="{{ $deskripsiMeta }}">
    <meta property="og:url" content="{{ $urlMeta }}">
    @if ($gambarMeta)
        <meta property="og:image" content="{{ $gambarMeta }}">
        <meta property="og:image:alt" content="{{ $judulMeta }}">
    @endif
    <meta name="twitter:card" content="{{ $gambarMeta ? 'summary_large_image' : 'summary' }}">
    <title>{{ $judulMeta }}</title>
    <link rel="canonical" href="{{ route('invitation.public', ['slug' => $undangan->slug_undangan]) }}">
    <link rel="stylesheet" href="{{ asset('themes/shared.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/'.$tema.'.css') }}">
    @if ($tema === 'classic')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Great+Vibes&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    @elseif ($tema === 'minimal')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    @elseif ($temaJawa)
        <link rel="stylesheet" href="{{ asset('css/undangan-jawa.css') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    @elseif ($tema === 'undangan-reality')
        <link rel="stylesheet" href="{{ asset('css/undangan-reality.css') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@500;600;700;800&family=Inter:wght@300;400;500;600&family=Yellowtail&display=swap" rel="stylesheet">
    @endif
    @livewireStyles
</head>
<body class="theme-{{ $tema }}" style="--accent-color: {{ $warnaAksen }}">
    @if ($temaTigaDimensi)
        <div class="ambient ambient-one"></div>
        <div class="ambient ambient-two"></div>
        @include('themes.partials.3d-music')
    @endif
    <main
        class="invitation-shell"
        x-data="weddingInvitation({{ \Illuminate\Support\Js::from($dataUndangan['akadAt']) }}, {{ \Illuminate\Support\Js::from(filled($dataUndangan['music'])) }})"
        x-on:keydown.escape.window="lightbox = null"
    >
        @yield('content')
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('weddingInvitation', (akadAt, hasMusic) => ({
                opened: false,
                playing: false,
                musicError: false,
                lightbox: null,
                countdown: { days: 0, hours: 0, minutes: 0, seconds: 0 },
                countdownTimer: null,

                init() {
                    this.updateCountdown();
                    this.countdownTimer = window.setInterval(() => this.updateCountdown(), 1000);
                },

                destroy() {
                    window.clearInterval(this.countdownTimer);
                },

                openInvitation() {
                    this.opened = true;
                    window.scrollTo({ top: 0, behavior: 'smooth' });

                    if (hasMusic) {
                        this.toggleMusic(true);
                    }
                },

                async copyGiftNumber(number) {
                    try {
                        await navigator.clipboard.writeText(number);

                        return true;
                    } catch {
                        return false;
                    }
                },

                toggleMusic(force) {
                    const audio = this.$refs.audio;

                    if (!audio) {
                        return;
                    }

                    const shouldPlay = typeof force === 'boolean' ? force : audio.paused;

                    if (!shouldPlay) {
                        audio.pause();
                        this.playing = false;
                        this.musicError = false;
                        return;
                    }

                    this.musicError = false;
                    audio.play()
                        .then(() => {
                            this.playing = !audio.paused;
                        })
                        .catch(() => {
                            this.playing = false;
                            this.musicError = true;
                        });
                },

                updateCountdown() {
                    const target = akadAt ? new Date(akadAt).getTime() : Number.NaN;
                    const remaining = Number.isFinite(target) ? Math.max(0, target - Date.now()) : 0;

                    this.countdown = {
                        days: Math.floor(remaining / 86400000),
                        hours: Math.floor(remaining / 3600000) % 24,
                        minutes: Math.floor(remaining / 60000) % 60,
                        seconds: Math.floor(remaining / 1000) % 60,
                    };
                },
            }));
        });
    </script>
    @if ($temaTigaDimensi)
        <script>
            window.WEDDING_CONFIG = {
                date: {{ \Illuminate\Support\Js::from($dataUndangan['akadAt']) }},
                groom: {{ \Illuminate\Support\Js::from($dataUndangan['groom']['nick']) }},
                bride: {{ \Illuminate\Support\Js::from($dataUndangan['bride']['nick']) }},
                flash: {{ \Illuminate\Support\Js::from((bool) (session('success') || $errors->any())) }}
            };
        </script>
    @endif
    @livewireScripts
    @if ($tema === 'classic')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
        <script>
            AOS.init({
                duration: 700,
                once: true,
                offset: 60,
                disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            });
        </script>
    @endif
    @if ($temaTigaDimensi)
    <script type="module" src="{{ asset($tema === 'undangan-reality' ? 'js%20copy/undangan.js' : 'js%20copy/undangan-jawa.js') }}"></script>
    @endif
</body>
</html>
