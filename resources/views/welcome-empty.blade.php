<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Undangan Pernikahan</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="grid min-h-screen place-items-center bg-stone-900 px-6 text-center text-stone-100">
    <main class="max-w-md">
        <p class="text-xs uppercase tracking-[0.3em] text-stone-400">Undangan digital</p>
        <h1 class="mt-4 font-serif text-3xl">Belum ada undangan aktif</h1>
        <p class="mt-3 text-sm leading-6 text-stone-300">
            Buat atau aktifkan undangan dari halaman admin agar dapat ditampilkan di sini.
        </p>
        <a href="{{ url('/admin/invitations/create') }}"
            class="mt-7 inline-flex rounded-full bg-stone-100 px-6 py-3 text-sm font-medium text-stone-900 transition hover:bg-white">
            Kelola undangan
        </a>
    </main>
</body>
</html>
