<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Coffee Shop — Sistem Kasir &amp; Self-Order Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            background-image: none;
        }
        @keyframes pulseLine {
            0%, 100% { opacity: 0.45; }
            50% { opacity: 1; }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
        }
        .bracket-glow {
            box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.12), 0 10px 25px -5px rgba(217, 119, 6, 0.2);
            animation: floatSlow 3.6s ease-in-out infinite;
        }
        .node-active {
            animation: pulseLine 2.8s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-white text-stone-900 antialiased selection:bg-amber-100 selection:text-amber-900">

    <!-- FLOATING PILL NAVBAR (InTourney Style) -->
    <div class="sticky top-0 z-40 pt-5 px-4 bg-gradient-to-b from-white via-white/95 to-transparent pb-2">
        <header class="max-w-4xl mx-auto bg-white rounded-full border border-stone-200/90 shadow-[0_6px_28px_rgba(0,0,0,0.06)] px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center text-white shadow-sm group-hover:scale-105 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                    </svg>
                </div>
                <span class="text-base font-extrabold tracking-tight">
                    <span class="text-amber-600">AR</span><span class="text-stone-900">Coffee</span>
                </span>
            </a>

            <!-- Center Nav Links -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-medium text-stone-600">
                <a href="#top" class="px-4 py-1.5 rounded-full bg-amber-600 text-white font-semibold shadow-sm transition">
                    Home
                </a>
                <a href="#features" class="px-3.5 py-1.5 rounded-full hover:text-stone-950 hover:bg-stone-100/80 transition">
                    Fitur
                </a>
                <a href="#how-it-works" class="px-3.5 py-1.5 rounded-full hover:text-stone-950 hover:bg-stone-100/80 transition">
                    Cara Kerja
                </a>
                <a href="#menu-preview" class="px-3.5 py-1.5 rounded-full hover:text-stone-950 hover:bg-stone-100/80 transition">
                    Menu
                </a>
                <a href="#database-info" class="px-3.5 py-1.5 rounded-full hover:text-stone-950 hover:bg-stone-100/80 transition">
                    Sistem POS
                </a>
            </nav>

            <!-- Right Actions: Separated Pelanggan CTA & Kasir Login -->
            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('kasir.index') }}" class="px-3.5 py-1.5 rounded-full border border-stone-200 hover:bg-stone-50 text-stone-700 text-xs sm:text-sm font-semibold transition">
                        Panel Kasir
                    </a>
                @else
                    <a href="{{ route('kasir.login') }}" data-open-auth="login" class="px-3.5 py-1.5 rounded-full border border-stone-200 hover:bg-stone-50 text-stone-600 hover:text-stone-900 text-xs sm:text-sm font-semibold transition">
                        Login Kasir
                    </a>
                @endauth
                <a href="{{ route('customer.entry') }}" class="px-4 py-1.5 rounded-full bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm font-semibold transition shadow-sm">
                    Pesan Kopi
                </a>
            </div>
        </header>
    </div>

    <!-- HERO SECTION -->
    <main id="top" class="max-w-5xl mx-auto px-5 sm:px-8 pt-14 pb-20 lg:pt-20 lg:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            <!-- Left Copy & Actions (7 cols) -->
            <div class="lg:col-span-7">
                <!-- Eyebrow -->
                <div class="inline-flex items-center gap-2 text-amber-600 text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] mb-4">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h5l3 10h8"/>
                    </svg>
                    <span>COFFEE SHOP POS &amp; QR SELF-ORDER MANAGEMENT</span>
                </div>

                <!-- Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.08] text-stone-900">
                    Pesanan jalan sendiri.
                    <span class="block text-amber-600 mt-1">Anda fokus meracik kopi.</span>
                </h1>

                <!-- Description -->
                <p class="mt-6 text-stone-500 text-base sm:text-[17px] leading-relaxed max-w-xl">
                    <strong class="font-semibold text-stone-800">AR Coffee Shop</strong> menggantikan antrean manual di kasir dengan pemesanan mandiri via QR Meja, pembayaran digital instan, layar antrean barista real-time, serta pencatatan transaksi otomatis ke database MySQL.
                </p>

                <!-- Primary & Secondary Pill Buttons (Focused 100% on Customer Ease of Access) -->
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('customer.entry') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm sm:text-[15px] shadow-sm transition active:scale-95">
                        <span>Mulai Pesan (Pelanggan)</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>

                    <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border border-stone-200 hover:border-stone-300 hover:bg-stone-50 text-stone-800 font-semibold text-sm sm:text-[15px] transition active:scale-95">
                        <span>Lihat Katalog Menu</span>
                        <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </a>
                </div>

                <!-- Separated Staff / Admin Portal Link -->
                <div class="mt-3">
                    <a href="{{ route('kasir.login') }}" data-open-auth="login" class="inline-flex items-center gap-2 px-3 py-2 -ml-3 rounded-full text-xs sm:text-sm font-semibold text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition">
                        <span>Portal Staf Admin / Kasir</span>
                        <svg class="w-4 h-4 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </a>
                </div>

                <!-- Footnote -->
                <p class="mt-5 text-xs text-stone-400 max-w-md leading-relaxed">
                    Sudah duduk di meja kafe? Pelanggan tidak perlu membuat akun — cukup masukkan nama &amp; nomor meja lalu pilih kopi.
                    <a href="#menu-preview" class="text-amber-600 font-semibold hover:underline">Lihat menu favorit.</a>
                </p>
            </div>

            <!-- Right Minimalist Bracket / Order Flow Diagram (5 cols, InTourney Bracket Style) -->
            <div class="lg:col-span-5 flex items-center justify-center lg:justify-end">
                <div class="w-full max-w-[400px] py-4 select-none" aria-label="Alur Pesanan Otomatis AR Coffee Shop">
                    <div class="flex items-center justify-between">

                        <!-- Column 1: 4 Initial Nodes -->
                        <div class="flex flex-col justify-between gap-5 w-32 sm:w-36">
                            <!-- Pair 1 -->
                            <div class="space-y-5">
                                <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/70 px-3 flex items-center gap-2 text-[11px] font-semibold text-stone-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Scan QR Meja
                                </div>
                                <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/70 px-3 flex items-center gap-2 text-[11px] font-semibold text-stone-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Pilih Menu
                                </div>
                            </div>

                            <!-- Spacer -->
                            <div class="h-8"></div>

                            <!-- Pair 2 -->
                            <div class="space-y-5">
                                <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/70 px-3 flex items-center gap-2 text-[11px] font-semibold text-stone-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                    Masuk MySQL
                                </div>
                                <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/70 px-3 flex items-center gap-2 text-[11px] font-semibold text-stone-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                    Layar Kasir
                                </div>
                            </div>
                        </div>

                        <!-- Connector 1 -> 2 -->
                        <div class="flex flex-col justify-between items-center w-6 sm:w-8 self-stretch py-[18px]">
                            <div class="w-full h-[56px] border-t-2 border-r-2 border-b-2 border-stone-200 rounded-r-md relative">
                                <div class="absolute -right-3 sm:-right-4 top-1/2 -translate-y-1/2 w-3 sm:w-4 h-0.5 bg-stone-200"></div>
                            </div>
                            <div class="w-full h-[56px] border-t-2 border-r-2 border-b-2 border-stone-200 rounded-r-md relative">
                                <div class="absolute -right-3 sm:-right-4 top-1/2 -translate-y-1/2 w-3 sm:w-4 h-0.5 bg-stone-200"></div>
                            </div>
                        </div>

                        <!-- Column 2: 2 Stage Nodes -->
                        <div class="flex flex-col justify-around self-stretch w-28 sm:w-32 py-6 ml-2">
                            <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/80 px-2.5 flex items-center justify-center text-[11px] font-bold text-stone-700 node-active">
                                Lunas Instan
                            </div>
                            <div class="h-9 rounded-lg bg-stone-100 border border-stone-200/80 px-2.5 flex items-center justify-center text-[11px] font-bold text-stone-700 node-active">
                                Disiapkan
                            </div>
                        </div>

                        <!-- Connector 2 -> Final -->
                        <div class="w-5 sm:w-7 h-[142px] border-t-2 border-r-2 border-b-2 border-amber-300/80 rounded-r-md relative">
                            <div class="absolute -right-3 sm:-right-4 top-1/2 -translate-y-1/2 w-3 sm:w-4 h-0.5 bg-amber-400"></div>
                        </div>

                        <!-- Column 3: Final Highlighted Pill (CHAMPION equivalent) -->
                        <div class="ml-2.5">
                            <div class="bracket-glow px-4 py-2.5 rounded-xl border-2 border-amber-600 bg-amber-50 text-amber-700 font-extrabold text-xs tracking-wider uppercase whitespace-nowrap">
                                SIAP SAJI &#x2615;
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- SECTION: FEATURES -->
    <section id="features" class="border-t border-stone-100 bg-stone-50/60 py-20 px-5 sm:px-8">
        <div class="max-w-5xl mx-auto">
            <div class="max-w-2xl mb-12">
                <p class="text-amber-600 text-xs font-bold uppercase tracking-[0.15em] mb-2">FITUR UNGGULAN</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                    Satu sistem terpadu untuk pelanggan, barista, dan kasir.
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-stone-900 text-base mb-2">QR Self-Order Per Meja</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">
                        Cetak kartu QR untuk meja 1 hingga 50 langsung dari panel kasir. Pelanggan cukup scan dari HP dan nomor meja terisi otomatis.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-stone-900 text-base mb-2">Antrean Kasir Real-Time</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">
                        Pesanan yang sudah dibayar muncul otomatis di layar kasir lengkap dengan notifikasi, status penyiapan barista, dan cetak struk.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-stone-900 text-base mb-2">Database MySQL Terpusat</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">
                        Didukung penuh oleh Laravel &amp; XAMPP MySQL untuk menyimpan katalog menu, akun kasir terenkripsi, serta riwayat transaksi harian.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: HOW IT WORKS -->
    <section id="how-it-works" class="py-20 px-5 sm:px-8 bg-white border-t border-stone-100">
        <div class="max-w-5xl mx-auto">
            <div class="text-center max-w-xl mx-auto mb-14">
                <p class="text-amber-600 text-xs font-bold uppercase tracking-[0.15em] mb-2">CARA KERJA</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                    Dari meja pelanggan ke meja barista dalam 3 langkah.
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="relative">
                    <div class="text-xs font-black text-amber-600 bg-amber-50 border border-amber-200/70 w-8 h-8 rounded-full flex items-center justify-center mb-4">01</div>
                    <h3 class="font-bold text-stone-900 text-base mb-1.5">Scan &amp; Pilih Kopi</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">Pelanggan memindai kode QR di meja, memilih minuman atau makanan favorit, lalu mengecek total keranjang.</p>
                </div>
                <div class="relative">
                    <div class="text-xs font-black text-amber-600 bg-amber-50 border border-amber-200/70 w-8 h-8 rounded-full flex items-center justify-center mb-4">02</div>
                    <h3 class="font-bold text-stone-900 text-base mb-1.5">Konfirmasi Pembayaran</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">Setelah pembayaran dikonfirmasi, pesanan otomatis tercatat ke database MySQL beserta kode struk unik.</p>
                </div>
                <div class="relative">
                    <div class="text-xs font-black text-amber-600 bg-amber-50 border border-amber-200/70 w-8 h-8 rounded-full flex items-center justify-center mb-4">03</div>
                    <h3 class="font-bold text-stone-900 text-base mb-1.5">Barista Siapkan &amp; Antar</h3>
                    <p class="text-sm text-stone-500 leading-relaxed">Kasir menekan <em>Mulai Siapkan</em> hingga <em>Tandai Selesai</em>, lalu pesanan diantar langsung ke nomor meja pelanggan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: MENU PREVIEW (LIVE FROM MYSQL) -->
    <section id="menu-preview" class="py-20 px-5 sm:px-8 bg-stone-50/60 border-t border-stone-100">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-amber-600 text-xs font-bold uppercase tracking-[0.15em] mb-2">KATALOG MENU</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                        Menu Favorit AR Coffee Shop
                    </h2>
                </div>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-amber-600 hover:text-amber-700">
                    <span>Lihat Semua &amp; Pesan</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                @foreach ($products as $item)
                <a href="{{ route('menu.index') }}" class="group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="h-36 sm:h-44 bg-stone-100 overflow-hidden relative">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2.5 right-2.5 bg-white/95 text-stone-700 text-[11px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                            {{ $item['category'] }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <h3 class="font-bold text-stone-900 text-sm sm:text-base mb-1">{{ $item['name'] }}</h3>
                        <p class="text-amber-600 font-extrabold text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION: POS CTA BANNER -->
    <section id="database-info" class="py-16 px-5 sm:px-8 bg-white border-t border-stone-100">
        <div class="max-w-5xl mx-auto bg-stone-950 rounded-3xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-amber-400 mb-2">PANEL MANAJEMEN KASIR</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Siap mengelola pesanan hari ini?</h2>
                <p class="text-stone-400 text-sm mt-2 leading-relaxed">
                    Masuk ke dashboard kasir untuk memantau pesanan baru, mencetak QR meja, melihat laporan transaksi MySQL, atau menambah menu baru.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('kasir.login') }}" data-open-auth="login" class="px-6 py-3 rounded-full bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm transition">
                    Login Admin / Kasir
                </a>
                <a href="{{ route('customer.entry') }}" class="px-6 py-3 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-200 font-semibold text-sm transition">
                    Akses Pelanggan
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-stone-100 py-8 px-5 sm:px-8 text-center text-xs text-stone-400">
        &copy; {{ date('Y') }} <strong class="text-stone-600">AR Coffee Shop</strong> &mdash; Laravel 12 &amp; MySQL POS System.
    </footer>

    @include('partials.auth-modal')
</body>
</html>
