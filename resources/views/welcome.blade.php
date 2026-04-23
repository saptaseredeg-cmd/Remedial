<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreshWash - Solusi Laundry Modern</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans']">
    <div class="relative min-h-screen">
        <nav class="flex items-center justify-between p-6 lg:px-12 bg-white/70 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <span class="text-xl font-bold text-slate-800 tracking-tight">FreshWash</span>
            </div>
            
            <div class="flex gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 py-2 px-4">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-blue-600 text-white py-2 px-6 rounded-full hover:bg-blue-700 transition">Daftar Sekarang</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-6 lg:px-12 pt-16 pb-24 text-center">
            <div class="inline-block px-4 py-1.5 mb-6 text-sm font-medium tracking-wide text-blue-700 uppercase bg-blue-100 rounded-full">
                Laundry Terpercaya di Kota Anda
            </div>
            <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 mb-8 leading-tight">
                Pakaian Bersih Tanpa <span class="text-blue-600 underline decoration-blue-200">Ribet.</span>
            </h1>
            <p class="max-w-2xl mx-auto text-lg text-slate-600 mb-10">
                Kami mencuci dengan hati. Dari noda membandel hingga pakaian halus, FreshWash memastikan pakaian Anda kembali bersih, wangi, dan rapi secepat kilat.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all hover:-translate-y-1">
                    Pesan Sekarang
                </a>
                <a href="#services" class="px-8 py-4 bg-white text-slate-700 font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all">
                    Lihat Layanan
                </a>
            </div>

            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-6 grayscale opacity-60 hover:grayscale-0 transition-all">
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <p class="font-bold text-slate-800">4.9/5 Rating</p>
                    <p class="text-sm text-slate-500">Kepuasan Pelanggan</p>
                </div>
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <p class="font-bold text-slate-800">2 Jam</p>
                    <p class="text-sm text-slate-500">Layanan Kilat</p>
                </div>
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <p class="font-bold text-slate-800">Antar Jemput</p>
                    <p class="text-sm text-slate-500">Gratis Ongkir*</p>
                </div>
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <p class="font-bold text-slate-800">Eco-Friendly</p>
                    <p class="text-sm text-slate-500">Deterjen Ramah Lingkungan</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>