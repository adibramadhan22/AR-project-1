<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AR Coffee Shop — Pesan Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            background-image: none;
        }
        @keyframes welcomeIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .welcome-card { animation: welcomeIn 0.25s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen flex flex-col text-stone-900 antialiased">

    <!-- TOP MODERN PILL NAVBAR -->
    <div class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-stone-200/80">
        <header class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <!-- Brand + Back to Home -->
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group" title="Kembali ke Halaman Depan">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-amber-700 flex items-center justify-center text-white shadow-sm group-hover:scale-105 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-base font-extrabold tracking-tight">
                                <span class="text-amber-600">AR</span><span class="text-stone-900">Coffee</span>
                            </span>
                            <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/80">
                                Self-Order
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Active Customer / Table Pill -->
                <div id="header-customer-pill" class="{{ ($customerName || $customerTable) ? 'flex' : 'hidden' }} items-center gap-1.5 pl-3 border-l border-stone-200 text-xs text-stone-600 truncate">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span id="table-badge" class="font-semibold text-stone-800 truncate">
                        @if($customerTable) Meja {{ $customerTable }} @endif
                        @if($customerName) &bull; {{ $customerName }} @endif
                    </span>
                </div>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <div id="header-clock" class="hidden md:block text-xs font-mono font-semibold text-stone-400 bg-stone-100 px-2.5 py-1.5 rounded-lg tabular-nums">
                    00:00
                </div>

                <button type="button" id="btn-edit-guest" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Atur Meja</span>
                </button>

                <a href="#cart-panel" class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition shadow-xs">
                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span id="order-count-badge" class="tabular-nums font-bold">0</span>
                    <span class="hidden sm:inline">Item</span>
                </a>
            </div>
        </header>
    </div>

    <!-- DATABASE STATUS BANNER (Only appears if XAMPP MySQL is OFF or not migrated yet) -->
    @if (session('setup_success'))
        <div class="bg-emerald-50 border-b border-emerald-200 px-4 py-2.5 text-xs text-emerald-800">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
                <span class="font-semibold">&#x2713; {{ session('setup_success') }}</span>
            </div>
        </div>
    @endif

    @if (session('setup_error'))
        <div class="bg-red-50 border-b border-red-200 px-4 py-2.5 text-xs text-red-700">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
                <span class="font-semibold">&#x26A0; {{ session('setup_error') }}</span>
            </div>
        </div>
    @endif

    @if (!empty($dbStatus) && $dbStatus !== 'connected')
        <div class="bg-amber-50 border-b border-amber-200/80 px-4 py-2.5 text-xs text-amber-900">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                    <span>{{ $dbMessage }}</span>
                </div>
                <form action="{{ route('database.setup') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-full bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] transition shadow-xs">
                        Inisialisasi Database MySQL Otomatis
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- MAIN CONTENT (2-Column Responsive Layout) -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 pb-28 lg:pb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

            <!-- LEFT: CATALOG MENU (8 Cols) -->
            <section class="lg:col-span-8" aria-label="Daftar menu">
                <!-- Title + Search + Filter Bar -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 sm:p-5 shadow-2xs mb-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-900">Katalog Menu</h1>
                            <p class="text-xs text-stone-500 mt-0.5">Pilih minuman &amp; camilan favorit Anda, disajikan hangat ke meja.</p>
                        </div>
                        <div class="relative w-full sm:w-64">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                </svg>
                            </span>
                            <input type="search" id="search-input" placeholder="Cari kopi atau makanan..." autocomplete="off"
                                class="w-full pl-9 pr-3.5 py-2 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-sm text-stone-800 placeholder:text-stone-400 transition">
                        </div>
                    </div>

                    <!-- Category Filter Pills -->
                    <div id="category-pills" class="flex items-center gap-2 overflow-x-auto pb-1" role="group">
                        <button type="button" class="cat-pill active" data-cat="all">Semua Menu</button>
                        <button type="button" class="cat-pill" data-cat="Minuman">&#x2615; Minuman</button>
                        <button type="button" class="cat-pill" data-cat="Makanan">&#x1F950; Makanan</button>
                    </div>
                </div>

                <!-- Menu Cards Grid -->
                <div id="menu-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4"></div>
            </section>

            <!-- RIGHT: STICKY ORDER SUMMARY / CART (4 Cols) -->
            <aside id="cart-panel" class="lg:col-span-4 lg:sticky lg:top-22 bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
                <!-- Cart Header -->
                <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h2 class="font-extrabold text-base text-stone-900">Ringkasan Pesanan</h2>
                        <p class="text-[11px] text-stone-400">Periksa item sebelum membayar</p>
                    </div>
                    <span id="order-item-count" class="hidden bg-amber-600 text-white text-xs font-bold px-2.5 py-0.5 rounded-full">0</span>
                </div>

                <!-- Cart Items List -->
                <div id="order-items" class="p-4 space-y-2.5 max-h-[320px] overflow-y-auto">
                    <div class="text-center py-10 px-4">
                        <div class="w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <p class="text-stone-500 font-semibold text-sm">Keranjang masih kosong</p>
                        <p class="text-stone-400 text-xs mt-0.5">Klik tombol <strong>+ Tambah</strong> pada menu di samping</p>
                    </div>
                </div>

                <!-- Customer Info & Checkout Footer -->
                <div class="p-5 bg-stone-50/70 border-t border-stone-100 space-y-3">
                    <div class="grid grid-cols-3 gap-2.5">
                        <div class="col-span-2">
                            <label for="customer-name" class="block text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-1">NAMA PEMESAN</label>
                            <input type="text" id="customer-name" placeholder="Nama Anda" autocomplete="name" value="{{ $customerName }}"
                                class="w-full px-3 py-2 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-sm font-medium text-stone-800 placeholder:text-stone-400 transition">
                        </div>
                        <div>
                            <label for="table-number" class="block text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-1">MEJA</label>
                            <input type="text" id="table-number" placeholder="No." autocomplete="off" value="{{ $customerTable }}"
                                class="w-full px-3 py-2 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-sm font-bold text-center text-stone-800 placeholder:text-stone-400 transition">
                        </div>
                    </div>

                    <div class="pt-2 border-t border-stone-200/70 flex justify-between items-baseline">
                        <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Total Bayar</span>
                        <span id="order-total" class="text-xl font-extrabold text-amber-600 tabular-nums">Rp 0</span>
                    </div>

                    <button id="btn-submit-order" type="button"
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm shadow-[0_10px_24px_-6px_rgba(217,119,6,0.5)] flex items-center justify-center gap-2 transition active:scale-[0.99]">
                        <span>Lanjut Pembayaran</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </aside>

        </div>
    </main>

    <!-- MOBILE FLOATING CART BAR -->
    <div id="mobile-cart-bar" class="lg:hidden fixed bottom-4 left-4 right-4 z-30 hidden">
        <a href="#cart-panel" class="bg-stone-900 text-white rounded-2xl px-4 py-3.5 shadow-2xl flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span id="mobile-cart-count" class="w-6 h-6 rounded-full bg-amber-500 text-white text-xs font-black flex items-center justify-center">0</span>
                <span class="text-sm font-semibold">Lihat Keranjang</span>
            </div>
            <span id="mobile-cart-total" class="font-extrabold text-amber-400 text-sm tabular-nums">Rp 0</span>
        </a>
    </div>

    <!-- WELCOME / GUEST SETUP MODAL (InTourney Modal Style) -->
    <div id="welcome-modal" class="fixed inset-0 bg-slate-900/35 backdrop-blur-[1.5px] flex items-center justify-center z-[70] hidden p-4" role="dialog" aria-modal="true" aria-labelledby="welcome-title">
        <div class="welcome-card bg-white rounded-2xl w-full max-w-[380px] p-6 shadow-[0_24px_60px_rgba(15,23,42,0.18)] border border-stone-100 relative">
            <button type="button" id="btn-close-welcome" aria-label="Tutup" class="absolute top-5 right-5 w-8 h-8 rounded-lg flex items-center justify-center text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
                &times;
            </button>
            <div class="pr-8 mb-5">
                <h2 id="welcome-title" class="text-[18px] font-bold text-stone-900 tracking-tight">Selamat Datang di AR Coffee</h2>
                <p class="text-xs text-stone-500 mt-0.5">Isi nama &amp; nomor meja Anda untuk mempermudah pengantaran pesanan.</p>
            </div>

            <div class="space-y-3.5">
                <div>
                    <label for="welcome-name-input" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1.5">NAMA PEMESAN</label>
                    <input id="welcome-name-input" type="text" placeholder="Contoh: Budi Santoso" autocomplete="name" maxlength="60" value="{{ $customerName }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 font-medium text-sm placeholder:text-stone-400 transition">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="welcome-table-input" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider">NOMOR MEJA</label>
                        <button type="button" onclick="document.getElementById('welcome-table-input').value='Take Away'" class="text-[11px] font-semibold text-amber-600 hover:underline">
                            Pilih Take Away?
                        </button>
                    </div>
                    <input id="welcome-table-input" type="text" placeholder="Contoh: 5 atau Take Away" autocomplete="off" maxlength="20" value="{{ $tableFromUrl ?: $customerTable }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 font-medium text-sm placeholder:text-stone-400 transition">
                </div>
                <button id="btn-welcome-enter" type="button"
                    class="w-full py-3 px-4 mt-1 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm shadow-[0_10px_24px_-6px_rgba(217,119,6,0.5)] flex items-center justify-center gap-2 transition">
                    <span>Simpan &amp; Mulai Pesan</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- PAYMENT MODAL -->
    <div id="payment-modal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1.5px] flex items-center justify-center z-50 hidden p-4" role="dialog" aria-modal="true">
        <div class="modal-content bg-white rounded-2xl w-full max-w-[380px] p-6 shadow-[0_24px_60px_rgba(15,23,42,0.2)] border border-stone-100">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-stone-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 bg-amber-600 rounded-xl flex items-center justify-center font-black text-white text-xs shadow-xs">QR</div>
                    <div>
                        <p class="text-stone-900 font-bold text-sm">Konfirmasi Pembayaran</p>
                        <p class="text-stone-400 text-[11px]">QRIS / Midtrans Instant Checkout</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Pemesan</p>
                    <p id="pay-customer" class="font-bold text-stone-900 text-sm mt-0.5"></p>
                    <p id="pay-table" class="text-xs text-amber-600 font-semibold"></p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">Total Tagihan</p>
                    <p id="pay-total" class="font-extrabold text-amber-600 text-xl mt-0.5 tabular-nums"></p>
                </div>
            </div>

            <div id="pay-items" class="bg-[#f4f7fb] rounded-xl p-3.5 space-y-1.5 mb-5 max-h-44 overflow-y-auto text-xs"></div>

            <div class="space-y-2">
                <button id="btn-confirm-pay" type="button"
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm shadow-[0_10px_24px_-6px_rgba(217,119,6,0.5)] flex items-center justify-center gap-2 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Bayar Sekarang</span>
                </button>
                <button id="btn-cancel-pay" type="button" class="w-full border border-stone-200 text-stone-600 py-2.5 rounded-xl font-semibold text-xs hover:bg-stone-50 transition">
                    Kembali ke Keranjang
                </button>
            </div>
        </div>
    </div>

    <!-- RECEIPT SUCCESS MODAL -->
    <div id="order-success-modal" class="fixed inset-0 bg-slate-900/45 backdrop-blur-[1.5px] flex items-center justify-center z-[60] hidden p-4" role="dialog" aria-modal="true">
        <div class="modal-content bg-white rounded-2xl w-full max-w-[380px] p-6 shadow-[0_24px_60px_rgba(15,23,42,0.22)] border border-stone-100">
            <div class="text-center mb-4">
                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-stone-900 font-extrabold text-lg">Pembayaran Berhasil!</h2>
                <p class="text-stone-500 text-xs mt-0.5">Pesanan Anda sedang disiapkan oleh barista</p>
                <p id="receipt-date" class="text-[11px] text-stone-400 mt-1"></p>
            </div>

            <div class="bg-[#f8fafc] rounded-xl p-4 border border-stone-200/70 mb-4">
                <div class="space-y-1 text-xs pb-3 mb-3 border-b border-dashed border-stone-200">
                    <div class="flex justify-between">
                        <span class="text-stone-400">Kode Struk</span>
                        <span id="receipt-order-id" class="font-mono font-bold text-stone-700"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-400">Pelanggan</span>
                        <span id="receipt-customer" class="font-semibold text-stone-800"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-400">Meja</span>
                        <span id="receipt-table" class="font-semibold text-stone-800"></span>
                    </div>
                </div>
                <div id="receipt-items" class="space-y-1.5 text-xs pb-3 mb-3 border-b border-dashed border-stone-200"></div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-xs text-stone-700 uppercase">Total Lunas</span>
                    <span id="receipt-total" class="font-extrabold text-amber-600 text-base tabular-nums"></span>
                </div>
            </div>

            <button id="btn-order-again" type="button"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm transition">
                Pesan Menu Lainnya
            </button>
        </div>
    </div>

    <!-- LIGHTBOX -->
    <div id="lightbox" class="fixed inset-0 bg-black/85 backdrop-blur-xs flex items-center justify-center z-[200] hidden p-4" role="dialog" aria-modal="true">
        <div id="lightbox-box" class="relative max-w-sm w-full lightbox-content">
            <img id="lightbox-img" src="" alt="" class="w-full rounded-2xl shadow-2xl object-cover max-h-[70vh]">
            <div class="mt-3 text-center">
                <p id="lightbox-name" class="text-white font-bold text-lg drop-shadow"></p>
                <p id="lightbox-price" class="text-amber-400 font-semibold text-sm mt-0.5"></p>
            </div>
            <button id="lightbox-close" type="button" aria-label="Tutup" class="absolute -top-3 -right-3 w-9 h-9 bg-white rounded-full flex items-center justify-center text-stone-700 text-xl font-bold hover:bg-stone-100 shadow-xl transition">&times;</button>
        </div>
    </div>

    <div id="toast-container" class="fixed bottom-6 right-6 flex flex-col gap-3 z-[100] pointer-events-none"></div>

    <script>
        window.MENU_CONFIG = {
            products: @json($products),
            customerName: @json($customerName),
            customerTable: @json($customerTable),
            tableFromUrl: @json($tableFromUrl),
            routes: {
                saveSession: "{{ route('api.customer.session') }}",
                storeOrder: "{{ route('api.orders.store') }}"
            }
        };
    </script>
    <script src="{{ asset('js/customer.js') }}"></script>
</body>
</html>
