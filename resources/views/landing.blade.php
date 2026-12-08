<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Undangan Digital</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
   <header class="fixed top-0 z-50 w-full ">
    <div class="max-w-7xl mx-auto flex items-center justify-between p5 p-5">
        <a href="#" class="text-2xl font-bold text-gray-900">
            {{-- <img src="{{ asset('img/logo.png') }}" alt="logo" class="w-20 h-20"> --}}
            Logo
        </a>

        {{-- Menu desktop --}}
        <nav class="hidden md:flex items-center gap-8 text-sm text-gray-600">
            <a href="#home" class="hover:text-primary transition">Home</a>
            <a href="#fitur" class="hover:text-primary transition">Fitur</a>
            <a href="#tema" class="hover:text-primary transition">Tema</a>
            <a href="#kontak" class="hover:text-primary transition">Kontak</a>
            <a href="#pesan" class="rounded-full bg-primary px-5 py-2 font-semibold text-white shadow-md shadow-primary/30 hover:bg-primary/90 transition">
                Buat Undangan
            </a>
        </nav>

        {{-- Menu mobile --}}
        <details class="relative md:hidden">
            <summary class="list-none cursor-pointer rounded-lg border border-primary px-3 py-2 text-primary">☰</summary>
            <nav class="absolute right-0 mt-3 flex w-48 flex-col gap-3 rounded-xl border border-primary bg-white p-4 text-sm text-gray-600 shadow-xl">
                <a href="#home" class="hover:text-primary">Home</a>
                <a href="#fitur" class="hover:text-primary">Fitur</a>
                <a href="#tema" class="hover:text-primary">Tema</a>
                <a href="#kontak" class="hover:text-primary">Kontak</a>
                <a href="#pesan" class="rounded-full bg-primary px-4 py-2 text-center font-semibold text-white">Buat Undangan</a>
            </nav>
        </details>
    </div>
</header>

 <section id="home" class="relative min-h-screen overflow-hidden bg-primary-50">
        <img src="{{ asset('img/blob.svg') }}" alt="" class="absolute inset-0 z-0 h-full w-full object-cover">

        <div class="relative z-10 max-w-7xl mx-auto grid min-h-screen grid-cols-1 items-center gap-10 px-5 py-16 md:grid-cols-2">
            {{-- Teks --}}
            <div class="text-center md:text-left">
                <span class="inline-block rounded-full bg-primary-100 px-4 py-1 text-sm font-medium text-primary-700">
                    Undangan Pernikahan
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-gray-900 md:text-6xl">
                    Undangan <span class="text-primary-600">Digital</span>
                </h1>
                <p class="mx-auto mt-5 max-w-md text-lg text-gray-600 md:mx-0">
                    Bagikan hari bahagiamu lewat satu link, lengkap dengan musik, galeri foto, dan ucapan dari tamu.
                </p>
                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row md:justify-start">
                    <a href="#pesan" class="rounded-full bg-primary-600 px-7 py-3 font-semibold text-white shadow-lg shadow-primary-200 transition hover:bg-primary-700">
                        Buat Undangan
                    </a>
                    <a href="#tema" class="rounded-full border border-primary-300 bg-white px-7 py-3 font-semibold text-primary-700 transition hover:bg-primary-50">
                        Lihat Tema
                    </a>
                </div>
            </div>

            {{-- Gambar --}}
            <div class="flex justify-center">
                <img src="{{ asset('img/hero.png') }}" alt="Contoh undangan digital" class="w-64 md:w-85">
            </div>
        </div>
    </section>
<section class="h-screen">
    hai
</section>
</body>
</html>