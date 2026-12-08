@php
    // Ganti dengan nomor WhatsApp-mu (format 62xxxxxxxxxx)
    $wa = 'https://wa.me/62859183999258';

    $menu = ['home' => 'Home', 'fitur' => 'Fitur', 'tema' => 'Tema', 'testimoni' => 'Testimoni', 'faq' => 'FAQ', 'kontak' => 'Kontak'];

    // Ikon: Lucide (garis) dan Simple Icons (logo brand)
    $icons = [
        'send' => '<path d="M10.03 15.76a3 3 0 0 0-1.8-1.8l-5.71-2.08a1 1 0 0 1 .1-1.8l17-7a1 1 0 0 1 1.3 1.3l-7 17a1 1 0 0 1-1.86-.04z" /> <path d="M20.7 3.3 9.34 14.66" />',
        'user' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /> <circle cx="12" cy="7" r="4" />',
        'message-circle' => '<path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719" />',
        'image' => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2" /> <circle cx="9" cy="9" r="2" /> <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />',
        'clock' => '<circle cx="12" cy="12" r="10" /> <path d="M12 6v6l4 2" />',
        'music' => '<path d="M21 16V3a1 1 0 0 0-1.28-.96l-10 2.917a1 1 0 0 0-.72.96V19" /> <circle cx="18" cy="16" r="3" /> <circle cx="6" cy="19" r="3" />',
        'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" /> <circle cx="12" cy="10" r="3" />',
        'heart' => '<path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />',
        'calendar' => '<path d="M8 2v3" /> <path d="M16 2v3" /> <rect x="3" y="3" width="18" height="18" rx="2" /> <path d="M3 9h18" />',
        'book-open' => '<path d="M12 5v16" /> <path d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z" />',
        'mail-open' => '<path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0z" /> <path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10" />',
        'pencil' => '<path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" /> <path d="m15 5 4 4" />',
        'user-check' => '<path d="m16 11 2 2 4-4" /> <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /> <circle cx="9" cy="7" r="4" />',
        'leaf' => '<path d="M11 20a10 10 0 0 0 10-10 25.9 25.9 0 0 0-1.04-7.281 1 1 0 0 0-1.755-.325C15.833 5.5 13 5.5 9.8 6.1A7 7 0 0 0 11 20" /> <path d="M2 21a5 5 0 0 1 2.911-4.544C7.613 15.212 8.351 15.24 11 13" />',
        'rocket' => '<path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" /> <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09" /> <path d="M9 12a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.4 22.4 0 0 1-4 2z" /> <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 .05 5 .05" />',
        'link' => '<path d="m11 6 1.5-1.5a5 5 0 0 1 8.415 3.51A5 5 0 0 1 19.5 11.5L18 13" /> <path d="m13 18-1.5 1.5a5 5 0 0 1-8.415-3.51A5 5 0 0 1 4.5 12.5L6 11" /> <path d="m9 15 6-6" />',
        'smartphone' => '<rect x="6" y="2" width="12" height="20" rx="2" ry="2" /> <path d="M12 18h.01" />',
        'globe' => '<circle cx="12" cy="12" r="10" /> <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" /> <path d="M2 12h20" />',
        'menu' => '<path d="M4 5h16" /> <path d="M4 12h16" /> <path d="M4 19h16" />',
        'chevron-left' => '<path d="m15 18-6-6 6-6" />',
        'chevron-right' => '<path d="m9 18 6-6-6-6" />',
        'chevron-down' => '<path d="m6 9 6 6 6-6" />',
        'check' => '<path d="M20 6 9 17l-5-5" />',
        'mail' => '<path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" /> <rect x="2" y="4" width="20" height="16" rx="2" />',
    ];
    $brand = [
        'whatsapp' => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
        'instagram' => 'M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077',
    ];

    $ikon = fn ($nama, $class = 'h-5 w-5') => new \Illuminate\Support\HtmlString(
        isset($brand[$nama])
            ? '<svg class="'.$class.'" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="'.$brand[$nama].'"/></svg>'
            : '<svg class="'.$class.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$icons[$nama].'</svg>'
    );

    // Hapus fitur yang belum ada di aplikasimu
    $fitur = [
        ['send', 'Sebar Lewat Link'], ['user', 'Nama Tamu Custom'], ['message-circle', 'Ucapan & Doa'],
        ['image', 'Galeri Foto'], ['clock', 'Hitung Mundur'], ['music', 'Musik Latar'], ['map-pin', 'Navigasi Maps'],
        ['heart', 'Love Story'], ['calendar', 'Jadwal Acara'], ['book-open', 'Ayat Pernikahan'],
    ];

    $harga = ['premium' => 'Rp99.000', 'basic' => 'Rp59.000'];

    $alasan = [
        ['mail-open', 'Desain Cantik & Modern', 'Pilihan tema minimalis, floral, elegan, sampai adat.'],
        ['pencil', 'Mudah Diubah', 'Teks, foto, musik, dan detail acara bisa diperbarui kapan saja.'],
        ['user-check', 'Terasa Personal', 'Setiap tamu disapa dengan namanya sendiri di undangan.'],
        ['music', 'Interaktif', 'Musik, galeri, dan animasi membuat undangan lebih hidup.'],
    ];

    $manfaat = [['leaf', 'Tanpa kertas'], ['rocket', 'Terkirim seketika'], ['link', 'Cukup satu link']];

    $berbagi = [
        ['smartphone', 'Kirim via WhatsApp', 'Bagikan link undangan langsung ke chat tamu atau grup keluarga.'],
        ['user', 'Link Nama Tamu', 'Buat link khusus agar nama tamu muncul di halaman pembuka.'],
        ['globe', 'Bagikan ke Medsos', 'Pasang link di story atau bio untuk teman-temanmu.'],
    ];

    $langkah = ['Hubungi Admin', 'Pilih Desain Tema', 'Kirim Data & Foto', 'Cek Hasilnya', 'Bagikan Link'];

    // Isi dengan testimoni asli dari pelanggan

    $faq = [
        ['Bagaimana cara pesannya?', 'Pilih tema, hubungi admin lewat WhatsApp, lalu kirim data dan foto untuk undanganmu.'],
        ['Berapa lama pengerjaannya?', 'Umumnya 1–2 hari setelah data lengkap kami terima.'],
        ['Berapa lama undangan aktif?', 'Sesuai paket yang dipilih. Tanyakan detailnya ke admin.'],
        ['Apakah bisa direvisi?', 'Bisa. Kirim saja perubahan datanya ke admin.'],
        ['Bisa pakai nama tamu yang berbeda-beda?', 'Bisa. Setiap tamu dapat menerima link dengan namanya sendiri.'],

    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; } .font-inter { font-family: 'Inter', sans-serif; }</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-700 antialiased">

    {{-- ===== HEADER ===== --}}
    <header class=" absolute top-0 z-50 w-full">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="#home" class="text-2xl font-bold text-primary-700">
                {{-- <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-9"> --}}
              Xeon Digital
            </a>

            <nav class="hidden items-center gap-6 text-sm lg:flex">
                @foreach ($menu as $id => $label)
                    <a href="#{{ $id }}" data-nav="{{ $id }}"
                       class="border-b-2 border-transparent py-1 transition hover:text-primary-600">{{ $label }}</a>
                @endforeach
              
            </nav>

            <details id="menu-mobile" class="relative lg:hidden">
                <summary class="cursor-pointer list-none rounded-lg border border-primary-600 px-3 py-2 text-primary-600">{{ $ikon('menu') }}</summary>
                <nav class="absolute right-0 mt-3 flex w-48 flex-col gap-3 rounded-xl border border-primary-200 bg-white p-4 text-sm shadow-xl">
                    @foreach ($menu as $id => $label)
                        <a href="#{{ $id }}" class="hover:text-primary-600">{{ $label }}</a>
                    @endforeach
                    <a href="{{ url('/admin/produks') }}" class="mt-2 pt-2 border-t border-gray-100 hover:text-primary-600">Admin</a>
                </nav>
            </details>
        </div>
    </header>

    <main>
        {{-- ===== HERO ===== --}}
        <section id="home" class="relative overflow-hidden min-h-screen bg-primary-50">
            <img src="{{ asset('img/blob.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">

            <div class="relative mx-auto grid min-h-[85vh] max-w-6xl items-center gap-10 px-5 pt-28 pb-16 md:grid-cols-2">
                <div class="text-center md:text-left" data-aos="fade-right">
                    <h1 class="text-4xl font-bold leading-tight text-primary-700 md:text-5xl">Undangan Digital</h1>
                    <p class="mx-auto mt-5 max-w-md text-lg md:mx-0">
                        Bagikan hari bahagiamu lewat satu link, lengkap dengan musik, galeri foto, dan ucapan dari tamu.
                    </p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row md:justify-start">
                        <a href="{{ $wa }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-7 py-3 font-semibold text-white shadow-lg shadow-primary-200 transition hover:bg-primary-700">
                            {{ $ikon('whatsapp') }} Konsultasi Gratis
                        </a>
                        <a href="#tema" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-700 px-7 py-3 font-semibold text-white transition hover:bg-primary-600">
                            {{ $ikon('chevron-down') }} Lihat Tema
                        </a>
                    </div>
                </div>
                <div class="flex justify-center" data-aos="fade-left" data-aos-delay="150">
                    <img src="{{ asset('img/hero.png') }}" alt="Contoh undangan digital" class="w-64 md:w-85">
                </div>
            </div>
        </section>

        {{-- ALASAN --}}
        <section class="px-5 py-16">
            <h2 data-aos="fade-up" class="text-center  text-3xl text-gray-900">Kenapa Memilih Undangan Kami?</h2>
            <div class="mx-auto mt-10 grid max-w-6xl gap-8 text-center sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($alasan as [$icon, $judul, $isi])
                    <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-primary-50 text-primary-600">{{ $ikon($icon, 'h-12 w-12') }}</div>
                        <h3 class="mt-4 font-semibold text-gray-900">{{ $judul }}</h3>
                        <p class="mt-2 text-sm">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===== FITUR ===== --}}
        <section id="fitur" class="scroll-mt-16 px-5 py-20">
            <div class="mx-auto max-w-3xl text-center">
                <h2 data-aos="fade-up" class="text-3xl font-bold text-gray-900">Fitur Terbaik</h2>
                <p class="mx-auto mt-3 max-w-md text-sm">Berbagai fitur untuk mempercantik dan melengkapi undanganmu.</p>

                {{-- Susunan desktop 3 - 4 - 3 --}}
                <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-12">
                    @foreach ($fitur as [$icon, $nama])
                        <div class="{{ $loop->index >= 3 && $loop->index <= 6 ? 'md:col-span-3' : 'md:col-span-4' }}" data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 4) * 80 }}">
                            <div class="flex h-full flex-col items-center gap-2 rounded-lg bg-primary-600 px-3 py-5 text-white transition hover:-translate-y-1 hover:bg-primary-700">
                                {{ $ikon($icon, 'h-7 w-7') }}
                                <span class="text-xs font-medium">{{ $nama }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== KATALOG ===== --}}
        <section id="tema" class="scroll-mt-16 bg-primary-50 px-5 py-20">
            <div class="mx-auto max-w-5xl text-center">
                <h2 data-aos="fade-up" class="text-3xl font-bold text-primary-700">Katalog</h2>
                <p class="text-2xl text-gray-900">Undangan Website</p>
                <p class="mt-3 text-sm">Pilih produk undangan yang sesuai dengan kebutuhanmu.</p>

                <div class="mx-auto mt-8 grid max-w-5xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($produks as $produk)
                        <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                            <article class="h-full overflow-hidden rounded-xl bg-white text-left shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($produk->img) }}"
                                    alt="{{ $produk->nama_produk }}"
                                    loading="lazy"
                                    class="aspect-square w-full object-fill"
                                >
                                <div class="p-4">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ $produk->nama_produk }}</h3>
                                    <p class="mt-1 font-bold text-primary-700">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                <div class="mt-3 flex flex-col sm:flex-row gap-2">
                                    <a href="{{ route('preview.show', $produk) }}"
                                       class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-gray-200 px-4 py-2 text-xs font-semibold text-gray-800 hover:bg-gray-300 transition">
                                        Preview
                                    </a>
                                    <a href="{{ $wa }}" target="_blank" rel="noopener"
                                       class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-primary-600 px-4 py-2 text-xs font-semibold text-white hover:bg-primary-700 transition">
                                        Hubungi admin
                                    </a>
                                </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <p class="col-span-full text-gray-600">Belum ada produk untuk ditampilkan.</p>
                    @endforelse
                </div>

                <h2 data-aos="fade-up" class="mt-16 text-3xl font-bold text-primary-700">Kami Bantu Sampai Hari H</h2>
                <p class="mt-3 text-sm">Sekarang giliranmu membagikan kabar bahagia.</p>
                <a href="{{ $wa }}" target="_blank" rel="noopener"
                   class="mt-5 inline-flex items-center justify-center gap-2 w-full max-w-md rounded-full bg-primary-600 px-6 py-3 font-semibold text-white shadow-lg shadow-primary-200 hover:bg-primary-700">
                    {{ $ikon('whatsapp') }} Konsultasi via WhatsApp GRATIS
                </a>
            </div>
        </section>

        {{-- CARA BERBAGI --}}
        <section class="px-5 py-16">
            <h2 data-aos="fade-up" class="text-center  text-3xl text-gray-900">Cara Baru Berbagi Kabar Bahagia</h2>
            <div class="mx-auto mt-10 grid max-w-5xl gap-5 md:grid-cols-3">
                @foreach ($berbagi as [$icon, $judul, $isi])
                    <article class="rounded-xl border transition-colors duration-150 hover:border-primary shadow border-gray-200 p-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                      
                        <div class="my-5 flex justify-center text-primary-600">{{ $ikon($icon, 'h-14 w-14') }}</div>
                        <p class="text-sm text-center font-inter">{{ $isi }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- LANGKAH --}}
       <section class="bg-primary-50 px-5 py-16 text-center">
    <h2 data-aos="fade-up" class="text-3xl text-gray-900">5 Langkah Mudah</h2>
    <ol class="mx-auto mt-10 grid max-w-5xl gap-6 sm:grid-cols-5">
        @foreach ($langkah as $teks)
            <li class="relative" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                {{-- garis ke langkah berikutnya --}}
                @unless ($loop->last)
                    <span class="absolute top-full left-1/2 h-6 w-0.5 -translate-x-1/2 bg-primary-600 sm:top-[1.375rem] sm:h-0.5 sm:w-[calc(100%+1.5rem)] sm:translate-x-0 sm:-translate-y-1/2"></span>
                @endunless

                <span class="relative z-10 mx-auto flex h-11 w-11 items-center justify-center rounded-full border-2 border-primary-600 bg-white font-bold text-primary-700">{{ $loop->iteration }}</span>
                <p class="mt-3 text-sm font-semibold text-gray-900">{{ $teks }}</p>
            </li>
        @endforeach
    </ol>
</section>
        {{-- ===== TESTIMONI ===== --}}
        <section id="testimoni" class="scroll-mt-16 bg-primary-50 px-5 py-20 overflow-hidden">
            <div class="mx-auto max-w-4xl">
                <h2 data-aos="fade-up" class="text-center text-2xl text-gray-900"><span class="font-bold text-primary-700">Apa Kata</span> Mereka?</h2>
                <div class="mt-8 flex items-center gap-2" data-aos="fade-up">
                    <button type="button" data-geser="-1" aria-label="Sebelumnya" class="cursor-pointer text-3xl text-primary-600">{{ $ikon('chevron-left', 'h-7 w-7') }}</button>
                    <div id="slider" class="flex flex-1 snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-3">
                        @foreach ($testimoni as $item)
                            <figure class="w-full shrink-0 snap-start rounded-xl bg-white p-5 shadow-sm md:w-[calc((100%-2rem)/3)]">
                                <figcaption class="flex items-center gap-3 border-b border-gray-100 pb-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-100 font-bold text-primary-700">{{ $loop->iteration }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $item->nama_pasangan }}</span>
                                </figcaption>
                                <blockquote class="pt-3 text-center text-sm">{{ $item->testimoni }}</blockquote>
                            </figure>
                        @endforeach
                    </div>
                    <button type="button" data-geser="1" aria-label="Berikutnya" class="cursor-pointer text-3xl text-primary-600">{{ $ikon('chevron-right', 'h-7 w-7') }}</button>
                </div>
            </div>
        </section>

        {{-- ===== FAQ ===== --}}
        <section id="faq" class="scroll-mt-16 px-5 py-20">
            <div class="mx-auto max-w-4xl">
                <h2 data-aos="fade-up" class="text-3xl font-bold tracking-widest text-primary-700">FAQ</h2>
                <div class="mt-5">
                    @foreach ($faq as [$tanya, $jawab])
                        <details name="faq" data-aos="fade-up" class="group border-b border-gray-200" @if ($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-medium text-gray-900">
                                {{ $tanya }}
                                <span class="text-primary-600 transition group-open:rotate-180">{{ $ikon('chevron-down') }}</span>
                            </summary>
                            <p class="px-2 pb-4 text-sm">{{ $jawab }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer id="kontak" class="border-t border-primary-100 bg-primary-50 px-5 pt-12 pb-6">
        <div class="mx-auto grid max-w-5xl gap-8 text-sm md:grid-cols-4" data-aos="fade-up" data-aos-offset="0">
            <div class="text-center md:col-span-2 md:pr-16">
                <p class="text-2xl font-bold text-primary-700">Xeon Digital</p>
                <p class="mt-3">Jasa pembuatan undangan pernikahan digital dengan desain cantik dan fitur yang praktis.</p>
            </div>
            <div>
                <h3 class="font-semibold text-primary-700">Lebih Dekat dengan Kami</h3>
                <ul class="mt-3 space-y-2">
                    <li><a href="{{ $wa }}" class="flex items-center gap-2 hover:text-primary-600">{{ $ikon('whatsapp', 'h-4 w-4') }} WhatsApp</a></li>
                    <li><a href="#" class="flex items-center gap-2 hover:text-primary-600">{{ $ikon('instagram', 'h-4 w-4') }} Instagram</a></li>
                    <li><a href="mailto:halo@example.com" class="flex items-center gap-2 hover:text-primary-600">{{ $ikon('mail', 'h-4 w-4') }} halo@example.com</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-primary-700">Explore</h3>
                <ul class="mt-3 space-y-2">
                    @foreach ($menu as $id => $label)
                        <li><a href="#{{ $id }}" class="hover:text-primary-600">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <p class="mt-10 text-center text-xs">Copyright © {{ date('Y') }} Undangan Digital</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Animasi saat scroll
        AOS.init({
            duration: 700,
            once: true,   // animasi cukup sekali
            offset: 60,
            disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        });

        // Tab katalog
        document.querySelectorAll('[data-tab]').forEach(btn => btn.addEventListener('click', () => {
            document.querySelectorAll('[data-tab]').forEach(b => b.setAttribute('aria-pressed', b === btn));
            document.querySelectorAll('[data-panel]').forEach(p => p.classList.toggle('hidden', p.dataset.panel !== btn.dataset.tab));
        }));

        // Slider testimoni
        const slider = document.getElementById('slider');
        document.querySelectorAll('[data-geser]').forEach(btn => btn.addEventListener('click', () => {
            const lebar = slider.firstElementChild.offsetWidth + 16;
            slider.scrollBy({ left: lebar * Number(btn.dataset.geser) });
        }));

        // Tutup menu mobile setelah diklik
        const menu = document.getElementById('menu-mobile');
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => menu.open = false));

        // Garis bawah menu mengikuti section aktif
        const observer = new IntersectionObserver(entries => entries.forEach(e => {
            if (!e.isIntersecting) return;
            document.querySelectorAll('[data-nav]').forEach(a => {
                const aktif = a.dataset.nav === e.target.id;
                a.classList.toggle('border-primary-600', aktif);
                a.classList.toggle('border-transparent', !aktif);
            });
        }), { rootMargin: '-45% 0px -50% 0px' });
        document.querySelectorAll('section[id], footer[id]').forEach(s => observer.observe(s));
    </script>
</body>
</html>