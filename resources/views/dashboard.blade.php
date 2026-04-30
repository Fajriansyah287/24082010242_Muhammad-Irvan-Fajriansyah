<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SeaBiz — Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm border-b px-6 py-4 flex justify-between items-center">
    <h1 class="font-bold text-xl text-blue-600">🌊 SeaBiz</h1>

    <div class="flex items-center gap-4">
        <span class="text-sm text-slate-600">
            Halo, <b>{{ auth()->user()->name }}</b>
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</nav>

<!-- ================= HERO ================= -->
<div class="relative bg-[url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e')] bg-cover bg-center pt-16 pb-24">
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="max-w-7xl mx-auto relative z-10 px-5 text-white">
        <h1 class="text-4xl font-extrabold mb-4">
            Selamat datang di SeaBiz 👋
        </h1>

        <p class="mb-6 text-slate-200">
            Platform bisnis perikanan modern untuk UMKM dan nelayan lokal.
        </p>

        <input type="text" placeholder="Cari produk..."
            class="w-full max-w-xl rounded-full px-5 py-3 text-black">
    </div>
</div>

<!-- ================= MENU ================= -->
<div class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-3 gap-6">

    <a href="{{ url('/marketplace') }}"
       class="bg-white p-6 rounded-2xl shadow hover:shadow-lg text-center">
        🛍️
        <h3 class="font-bold mt-2">Marketplace</h3>
        <p class="text-sm text-gray-500">Belanja produk</p>
    </a>

    <a href="{{ url('/harga') }}"
       class="bg-white p-6 rounded-2xl shadow hover:shadow-lg text-center">
        💰
        <h3 class="font-bold mt-2">Info Harga</h3>
        <p class="text-sm text-gray-500">Cek harga ikan</p>
    </a>

    <a href="{{ url('/pesanan') }}"
       class="bg-white p-6 rounded-2xl shadow hover:shadow-lg text-center">
        📦
        <h3 class="font-bold mt-2">Pesanan</h3>
        <p class="text-sm text-gray-500">Lihat pesanan</p>
    </a>

</div>

<!-- ================= PRODUK DUMMY ================= -->
<div class="max-w-6xl mx-auto px-5 pb-16">

    <h2 class="text-2xl font-bold mb-6">🔥 Produk Terbaru</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        @for($i = 1; $i <= 8; $i++)
        <div class="bg-white p-4 rounded-xl shadow">
            <img src="https://via.placeholder.com/200"
                 class="rounded-lg mb-3">

            <h4 class="font-bold text-sm">Produk {{ $i }}</h4>
            <p class="text-xs text-gray-500">Surabaya</p>

            <p class="text-blue-600 font-bold mt-2">Rp 20.000</p>

            <button class="mt-3 w-full bg-blue-500 text-white py-2 rounded-lg text-sm">
                Beli
            </button>
        </div>
        @endfor

    </div>

</div>

</body>
</html>