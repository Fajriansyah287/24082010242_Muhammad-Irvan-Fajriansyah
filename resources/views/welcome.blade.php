<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SeaBiz - Platform Bisnis Perikanan</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>

<body class="bg-slate-50">

<!-- NAVBAR -->
<nav class="fixed w-full top-0 bg-slate-900/90 backdrop-blur text-white px-6 py-4 flex justify-between items-center z-50">
  <div class="font-bold text-xl">🐟 Sea<span class="text-cyan-400">Biz</span></div>

  <div class="flex gap-3">
    @guest
      <a href="{{ route('login') }}" class="border px-4 py-2 rounded hover:text-cyan-400">Masuk</a>
      <a href="{{ route('register') }}" class="bg-cyan-500 px-4 py-2 rounded hover:bg-cyan-600">Daftar</a>
    @endguest

    @auth
      <a href="{{ route('dashboard') }}" class="bg-green-500 px-4 py-2 rounded">Dashboard</a>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="bg-red-500 px-4 py-2 rounded">Logout</button>
      </form>
    @endauth
  </div>
</nav>

<!-- HERO -->
<section class="h-screen flex items-center justify-center text-center text-white relative">

  <!-- Background Image -->
  <div class="absolute inset-0 bg-cover bg-center"
       style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');">
  </div>

  <!-- Overlay -->
  <div class="absolute inset-0 bg-black/70"></div>

  <!-- Content -->
  <div class="relative z-10 px-6">
    <h1 class="text-4xl md:text-6xl font-bold mb-4">
      Platform Bisnis <span class="text-cyan-400">Perikanan</span>
    </h1>

    <p class="max-w-xl mx-auto text-slate-200 mb-8">
      Menghubungkan nelayan, penjual, dan pembeli dalam satu platform modern.
    </p>

    <div class="flex gap-4 justify-center flex-wrap">
      <a href="{{ route('register') }}" class="bg-cyan-500 px-6 py-3 rounded-lg font-bold hover:bg-cyan-600">
        Mulai Sekarang
      </a>

      <a href="{{ route('login') }}" class="border px-6 py-3 rounded-lg hover:bg-white hover:text-black">
        Login
      </a>
    </div>
  </div>

</section>

<!-- FEATURES -->
<section class="py-16 px-6 max-w-6xl mx-auto">
  <h2 class="text-3xl font-bold text-center mb-10">Kenapa SeaBiz?</h2>

  <div class="grid md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow">
      <h3 class="font-bold mb-2">📈 Harga Real-time</h3>
      <p>Pantau harga ikan langsung dari berbagai daerah.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
      <h3 class="font-bold mb-2">🛡️ Aman</h3>
      <p>Transaksi aman dengan sistem terpercaya.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
      <h3 class="font-bold mb-2">🚚 Cepat</h3>
      <p>Pengiriman cepat menjaga kualitas produk.</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-900 text-white text-center py-6">
  © 2025 SeaBiz
</footer>

</body>
</html>