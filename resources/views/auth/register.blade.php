<!DOCTYPE html>
<html lang="id">
<body class="font-inter bg-complex min-h-screen text-slate-800 m-0">

@if(session('status'))
<div class="fixed top-5 right-5 z-50 rounded-2xl px-5 py-3 text-sm font-semibold bg-emerald-50 border border-emerald-200 text-emerald-900 shadow">
    {{ session('message') }}
</div>
@endif
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar — SeaBiz</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        inter: ['Inter', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#1d9bf0',
                            dark: '#102a43',
                            muted: '#5b6c89'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .bg-complex {
            background: radial-gradient(circle at top, rgba(29, 155, 240, 0.15), transparent 28%), #f6f9ff;
        }
        .bg-complex::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle at 20% 10%, rgba(29, 155, 240, 0.15), transparent 10%),
                              radial-gradient(circle at 80% 20%, rgba(72, 201, 176, 0.2), transparent 12%);
            pointer-events: none;
            z-index: -1;
        }
        .visual-overlay::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 28% 22%, rgba(29, 155, 240, 0.15), transparent 24%),
                        radial-gradient(circle at 80% 32%, rgba(72, 201, 176, 0.16), transparent 16%);
            pointer-events: none;
        }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-inter bg-complex min-h-screen text-slate-800 m-0">
    <main class="min-h-screen grid place-items-center p-5 md:p-8">
        <section class="w-full max-w-[1100px] grid grid-cols-1 lg:grid-cols-[1.1fr_0.95fr] gap-6 md:gap-9">
            
            <article class="relative min-h-[420px] lg:min-h-[540px] bg-gradient-to-b from-[#e8f5ff] to-white rounded-[28px] lg:rounded-[32px] border border-slate-900/10 shadow-[0_32px_80px_rgba(15,23,42,0.08)] overflow-hidden visual-overlay hidden sm:block">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80" alt="Pantai dan laut" class="absolute inset-0 w-full h-full object-cover" />
                <div class="absolute inset-0 flex flex-col justify-between p-8 lg:p-10 text-slate-900 z-10">
                    <div>
                        <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-emerald-500/10 text-slate-900 font-semibold text-sm backdrop-blur-md w-max">
                            <span class="w-8 h-8 grid place-items-center rounded-full bg-white shadow-md">🌊</span> SeaBiz
                        </div>
                        <h1 class="text-[clamp(2rem,2.7vw,3.4rem)] leading-[1.02] mt-6 text-[#0b2441] font-extrabold tracking-tight">Bangun bisnis perikanan Anda dengan tampilan modern dan profesional.</h1>
                        <p class="max-w-[420px] mt-4 text-base leading-[1.8] text-slate-700 font-medium">Daftar sekarang untuk mulai menjual, memantau stok, dan menjangkau pelanggan baru melalui SeaBiz.</p>
                    </div>
                    <div class="w-full max-w-[280px] p-6 rounded-[28px] bg-white/95 border border-slate-900/10 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur-xl">
                        <h3 class="text-[1.05rem] mb-3 text-brand-dark font-bold">Keunggulan SeaBiz</h3>
                        <div class="grid gap-3">
                            <div class="flex items-start gap-3 text-slate-700 text-[15px] leading-[1.7] font-medium">
                                <span class="w-8 h-8 rounded-xl grid place-items-center bg-blue-500/10 text-brand-blue text-sm font-bold flex-shrink-0">✓</span>
                                Tampilan seleksi produk profesional
                            </div>
                            <div class="flex items-start gap-3 text-slate-700 text-[15px] leading-[1.7] font-medium">
                                <span class="w-8 h-8 rounded-xl grid place-items-center bg-blue-500/10 text-brand-blue text-sm font-bold flex-shrink-0">✓</span>
                                Daftar cepat dengan email atau username
                            </div>
                            <div class="flex items-start gap-3 text-slate-700 text-[15px] leading-[1.7] font-medium">
                                <span class="w-8 h-8 rounded-xl grid place-items-center bg-blue-500/10 text-brand-blue text-sm font-bold flex-shrink-0">✓</span>
                                Mendukung UMKM dan pedagang lokal
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="bg-white p-8 md:p-11 flex flex-col justify-center rounded-[28px] lg:rounded-[32px] border border-slate-900/10 shadow-[0_32px_80px_rgba(15,23,42,0.08)]">
                <h1 class="text-[clamp(2rem,2.2vw,2.6rem)] mb-2 font-extrabold text-slate-900 tracking-tight">Daftar</h1>
                <p class="text-brand-muted mb-4 leading-[1.75] max-w-[420px] font-medium">Isi data berikut untuk membuat akun SeaBiz Anda.</p>
                @if(session('status'))
                <div class="mb-6 rounded-3xl border px-5 py-4 text-sm font-semibold {{ session('status') === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900' }}">
                    <span class="block mb-1">{{ session('status') === 'success' ? 'Berhasil' : 'Gagal' }}</span>
                    <span>{{ session('message') }}</span>
                </div>
                @endif
                
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                    {{ $errors->first() }}
                </div>
                @endif
                <form id="registerForm" method="POST" action="{{ url('/register') }}">
                    @csrf
                    <div class="grid gap-2 mb-4">
                        <label for="name" class="block font-semibold text-slate-900 text-sm">Nama Lengkap</label>
                        <input id="name" name="nama" type="text" placeholder="Nama Lengkap" required autocomplete="name" class="w-full border border-slate-900/10 rounded-2xl px-5 py-4 text-[15px] text-brand-dark bg-[#f8fbff] outline-none transition-all focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/10" />
                    </div>

                    <div class="grid gap-2 mb-4">
                        <label for="email" class="block font-semibold text-slate-900 text-sm">Email</label>
                        <input id="email" name="email" type="email" placeholder="email@domain.com" required autocomplete="email" class="w-full border border-slate-900/10 rounded-2xl px-5 py-4 text-[15px] text-brand-dark bg-[#f8fbff] outline-none transition-all focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/10" />
                    </div>

                    <div class="grid gap-2 mb-4">
                        <label for="username" class="block font-semibold text-slate-900 text-sm">Username</label>
                        <input id="username" name="username" type="text" placeholder="_budiputra" required autocomplete="username" class="w-full border border-slate-900/10 rounded-2xl px-5 py-4 text-[15px] text-brand-dark bg-[#f8fbff] outline-none transition-all focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/10" />
                    </div>
                    
                    <div class="grid gap-2 mb-6">
                        <label for="password" class="block font-semibold text-slate-900 text-sm">Password</label>
                        <div class="flex gap-2">
                            <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="new-password" class="flex-1 border border-slate-900/10 rounded-2xl px-5 py-4 text-[15px] text-brand-dark bg-[#f8fbff] outline-none transition-all focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/10" />
                            <button type="button" onclick="togglePassword()" class="px-4 border border-slate-900/10 rounded-2xl bg-white font-semibold text-slate-800 hover:border-brand-blue/30 hover:-translate-y-px transition-all">👁️</button>
                        </div>
                    </div>

                    <input type="hidden" name="role" value="pengguna" />
                    <button id="registerSubmitBtn" type="submit" class="w-full mt-3.5 px-5 py-4 border-none rounded-2xl text-white bg-gradient-to-br from-[#1d9bf0] to-[#1645b4] text-base font-bold cursor-pointer transition-all hover:-translate-y-px hover:shadow-[0_20px_40px_rgba(29,155,240,0.24)]">
                        <span id="registerButtonText">Daftar</span>
                        <span id="registerButtonSpinner" class="hidden ml-2">⏳</span>
                    </button>
                </form>
                
                <div class="inline-flex items-center gap-2 mt-6 mb-1 py-3 px-4 rounded-[18px] bg-brand-blue/10 text-slate-900 text-sm font-semibold w-max">Atau daftar dengan</div>
                
                <button type="button" class="w-full mt-2 inline-flex items-center justify-center gap-2.5 border border-slate-900/10 rounded-2xl px-5 py-3.5 bg-white text-slate-800 font-semibold cursor-pointer transition-all hover:border-brand-blue/30 hover:-translate-y-px">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                    Daftar dengan Google
                </button>
                
                <p class="mt-7 text-sm text-brand-muted font-medium">Sudah punya akun? <a href="{{ url('/login') }}" class="text-brand-blue font-semibold hover:underline">Masuk di sini</a></p>
            </article>
        </section>
    </main>

    <script>
        function togglePassword() {
            const field = document.getElementById('password');
            field.type = field.type === 'password' ? 'text' : 'password';
        }

        document.getElementById('registerForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('registerSubmitBtn');
            const text = document.getElementById('registerButtonText');
            const spinner = document.getElementById('registerButtonSpinner');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
            }
            if (text) text.textContent = 'Memproses...';
            if (spinner) spinner.classList.remove('hidden');
        });
    </script>
</body>
</html>