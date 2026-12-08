<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview {{ $produk->nama_produk }} - Undangan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="font-bold text-xl text-primary-700">Undangan Digital</a>
            <a href="/" class="text-sm text-gray-600 hover:text-primary-600">Kembali ke Katalog</a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <img src="{{ $img }}" alt="{{ $produk->nama_produk }}" class="w-full h-80 object-cover">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $produk->nama_produk }}</h1>
                <p class="text-gray-600 mb-6">Preview tampilan undangan tema {{ $produk->nama_produk }}.</p>

                <div class="flex gap-3">
                    <a href="{{ url('wa.me/6280000000000') }}" target="_blank" rel="noopener"
                       class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-6 py-3 text-white font-semibold hover:bg-primary-700 transition">
                        Hubungi Admin
                    </a>
                    <a href="/" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-gray-200 px-6 py-3 text-gray-800 font-semibold hover:bg-gray-300 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
