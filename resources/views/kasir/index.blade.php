<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AR Coffee Shop — Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-stone-100 h-screen flex flex-col overflow-hidden">

    <!-- HEADER -->
    <header class="relative bg-gradient-to-r from-stone-950 via-stone-900 to-stone-800 text-white px-3 sm:px-5 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-0 py-2 sm:py-0 z-10 shadow-2xl">
        <div class="absolute inset-0 pointer-events-none" style="background-image:radial-gradient(circle,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:28px 28px;"></div>
        <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-70"></div>
        <div class="absolute -left-10 top-0 bottom-0 w-48 bg-amber-600 opacity-[0.06] blur-3xl pointer-events-none"></div>

        <!-- Logo + Brand -->
        <div class="flex items-center gap-2 sm:gap-4 py-1 sm:py-3.5 relative">
            <div class="relative shrink-0">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-400 to-amber-700 flex flex-col items-center justify-center shadow-xl shadow-amber-900/50 ring-1 ring-white/10 overflow-hidden p-1.5">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                        <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                    </svg>
                    <span class="text-white text-[9px] font-black tracking-[0.14em] leading-none mt-0.5 opacity-90">AR</span>
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 rounded-full border-2 border-stone-900 shadow"></div>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-sm sm:text-base font-extrabold leading-none tracking-tight text-white flex items-center whitespace-nowrap">
                        <span id="brand-name"></span><span class="brand-cursor">|</span>
                    </h1>
                    <span class="hidden sm:inline text-[9px] font-black border border-amber-500/50 text-amber-400 bg-amber-500/10 px-1.5 py-0.5 rounded tracking-[0.18em] uppercase">Kasir</span>
                </div>
                <p class="hidden sm:block text-[11px] text-stone-400 mt-1 leading-none">Panel Manajemen Pesanan &amp; Database</p>
            </div>
        </div>

        <!-- Live Clock -->
        <div class="hidden md:flex flex-col items-center select-none relative">
            <div id="header-clock" class="text-2xl font-bold font-mono text-white tabular-nums tracking-wider drop-shadow-md">00:00</div>
            <div id="header-date" class="text-[10px] text-stone-400 mt-0.5 tracking-wide"></div>
        </div>

        <!-- Right: Nav + User -->
        <div class="flex flex-wrap items-center gap-2 py-1 sm:py-3.5 relative">
            <!-- Nav Tabs -->
            <nav class="flex gap-2" aria-label="Navigasi utama">
                <button id="tab-pesanan" type="button" class="tab-btn relative flex items-center gap-2 px-3.5 py-2 rounded-lg bg-amber-600 text-white font-semibold text-sm transition-all hover:bg-amber-500 shadow-md shadow-amber-900/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Pesanan
                    <span id="pesanan-badge" class="hidden absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center leading-none">0</span>
                </button>
                <button id="tab-riwayat" type="button" class="tab-btn flex items-center gap-2 px-3.5 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Riwayat
                </button>
                <button id="tab-menu" type="button" class="tab-btn flex items-center gap-2 px-3.5 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Menu
                </button>
            </nav>

            <!-- Divider -->
            <div class="hidden sm:block w-px h-6 bg-stone-700"></div>

            <!-- User badge + logout -->
            <div class="flex items-center gap-2">
                <div class="flex items-center gap-2 bg-stone-800 rounded-lg px-2.5 py-1.5 ring-1 ring-stone-700">
                    <div class="w-5 h-5 bg-amber-600 rounded-full flex items-center justify-center">
                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </div>
                    <span id="header-username" class="text-xs font-semibold text-stone-300 hidden sm:block">{{ $user->name }}</span>
                </div>
                <a href="{{ route('kasir.qr') }}" class="flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-stone-700 text-stone-400 text-xs font-semibold hover:bg-stone-700 hover:text-white hover:border-stone-600 transition active:scale-95">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                    QR Meja
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button id="btn-logout" type="submit" class="flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-stone-700 text-stone-400 text-xs font-semibold hover:bg-stone-700 hover:text-white hover:border-stone-600 transition active:scale-95">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex overflow-hidden">

        <!-- VIEW: PESANAN MASUK (default) -->
        <div id="view-pesanan" class="flex-1 flex flex-col overflow-hidden">
            <!-- Stats bar -->
            <div class="bg-white border-b border-stone-200 px-6 py-3 shrink-0">
                <div class="flex gap-4 flex-wrap">
                    <div class="flex items-center gap-2.5 px-4 py-2 bg-amber-50 rounded-xl border border-amber-100">
                        <div class="w-2.5 h-2.5 bg-amber-500 rounded-full"></div>
                        <span class="text-xs font-semibold text-amber-700">Pesanan Baru</span>
                        <span id="stat-new" class="text-xl font-black text-amber-600 tabular-nums">0</span>
                    </div>
                    <div class="flex items-center gap-2.5 px-4 py-2 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-pulse"></div>
                        <span class="text-xs font-semibold text-blue-700">Sedang Disiapkan</span>
                        <span id="stat-processing" class="text-xl font-black text-blue-600 tabular-nums">0</span>
                    </div>
                    <div class="flex items-center gap-2.5 px-4 py-2 bg-green-50 rounded-xl border border-green-100">
                        <div class="w-2.5 h-2.5 bg-green-500 rounded-full"></div>
                        <span class="text-xs font-semibold text-green-700">Selesai</span>
                        <span id="stat-done" class="text-xl font-black text-green-600 tabular-nums">0</span>
                    </div>
                    <div class="ml-auto flex items-center gap-2">
                        <a href="{{ route('menu.index') }}" target="_blank" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-amber-700 text-xs font-semibold hover:bg-amber-100 active:scale-95 transition">
                            &#x2615; Buka Halaman Menu
                        </a>
                        <button id="btn-clear-orders" type="button" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 text-stone-500 text-xs font-semibold hover:bg-stone-50 active:scale-95 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Bersihkan Selesai
                        </button>
                    </div>
                </div>
            </div>
            <!-- Order list -->
            <div class="flex-1 overflow-y-auto p-6">
                <div id="pending-orders-list"></div>
            </div>
        </div>

        <!-- VIEW: RIWAYAT TRANSAKSI -->
        <div id="view-riwayat" class="flex-1 p-6 overflow-y-auto hidden">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-xl text-stone-800">Riwayat Transaksi (Database MySQL)</h2>
                    <button id="btn-reset-history" type="button" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 text-red-500 text-sm font-semibold hover:bg-red-50 active:scale-95 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Riwayat
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-stone-100 text-stone-600 text-sm">
                            <tr>
                                <th class="p-3 rounded-l-lg">ID Transaksi</th>
                                <th class="p-3">Pelanggan</th>
                                <th class="p-3">Meja</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3 rounded-r-lg text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaction-table-body" class="divide-y divide-stone-100 text-sm">
                            <tr><td colspan="7" class="p-8 text-center text-stone-400">Memuat transaksi...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- VIEW: KELOLA MENU -->
        <div id="view-menu" class="flex-1 p-6 overflow-y-auto hidden">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h2 class="font-bold text-xl text-stone-800">Kelola Menu Kopi &amp; Makanan</h2>
                        <p class="text-xs text-stone-400 mt-0.5">Data menu tersimpan langsung di tabel <code class="bg-stone-100 px-1 rounded">products</code> MySQL</p>
                    </div>
                    <button id="btn-add-product" type="button" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-600 text-white text-sm font-bold hover:bg-amber-700 active:scale-95 transition shadow-md">
                        + Tambah Menu Baru
                    </button>
                </div>
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
            </div>
        </div>

    </main>

    <!-- MODAL: FORM TAMBAH / EDIT MENU -->
    <div id="product-modal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 hidden" role="dialog" aria-modal="true">
        <div class="modal-content bg-white rounded-2xl p-6 w-96 shadow-2xl">
            <h3 id="product-modal-title" class="font-bold text-lg text-stone-800 mb-4">Tambah Menu</h3>
            <form id="product-form" class="space-y-3">
                <input type="hidden" id="prod-id">
                <div>
                    <label class="block text-xs font-semibold text-stone-500 uppercase mb-1">Nama Menu</label>
                    <input type="text" id="prod-name" required placeholder="Contoh: Caramel Macchiato"
                        class="w-full px-3 py-2 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase mb-1">Kategori</label>
                        <select id="prod-category" class="w-full px-3 py-2 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm bg-white">
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase mb-1">Harga (Rp)</label>
                        <input type="number" id="prod-price" required min="0" step="500" placeholder="18000"
                            class="w-full px-3 py-2 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-500 uppercase mb-1">URL Gambar</label>
                    <input type="url" id="prod-image" placeholder="https://images.unsplash.com/..."
                        class="w-full px-3 py-2 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="prod-active" checked class="w-4 h-4 accent-amber-600 rounded">
                    <label for="prod-active" class="text-sm text-stone-700 font-medium">Tampilkan di halaman pelanggan</label>
                </div>
                <div class="flex gap-2 pt-3">
                    <button type="submit" class="flex-1 bg-amber-600 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-amber-700 transition">Simpan</button>
                    <button type="button" id="btn-close-product-modal" class="px-4 py-2.5 rounded-xl border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 transition">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: STRUK PEMBAYARAN -->
    <div id="receipt-modal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 hidden"
        role="dialog" aria-modal="true" aria-labelledby="receipt-title">
        <div class="modal-content bg-white rounded-xl p-6 w-96 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="text-center border-b border-dashed border-stone-300 pb-4 mb-4">
                <div class="text-3xl mb-1">&#x2615;</div>
                <h2 id="receipt-title" class="font-bold text-xl tracking-widest">AR COFFEE SHOP</h2>
                <p class="text-sm text-stone-500">Jl. Kopi No. 123, Jakarta</p>
                <p class="text-sm text-stone-500">Telp: 0812-3456-7890</p>
            </div>
            <div id="receipt-content" class="text-sm space-y-2 mb-4"></div>
            <div class="border-t border-dashed border-stone-300 pt-4 mb-4 text-center">
                <p class="font-bold">Terima Kasih!</p>
                <p class="text-xs text-stone-500">Selamat Menikmati &#x2615;</p>
            </div>
            <button id="btn-print" type="button" class="no-print w-full bg-stone-800 text-white py-2 rounded-lg hover:bg-stone-700 transition mb-2">
                &#x1F5A8;&#xFE0F; Cetak Struk
            </button>
            <button id="btn-close-receipt" type="button" class="no-print w-full border border-stone-300 text-stone-700 py-2 rounded-lg hover:bg-stone-50 transition">
                Tutup
            </button>
        </div>
    </div>

    <div id="toast-container" class="fixed bottom-6 right-6 flex flex-col gap-3 z-[100] pointer-events-none"></div>

    <script>
        window.KASIR_ROUTES = {
            orders: "{{ route('api.kasir.orders') }}",
            orderStatusBase: "{{ url('/api/kasir/orders') }}",
            clearOrders: "{{ route('api.kasir.orders.clear') }}",
            transactions: "{{ route('api.kasir.transactions') }}",
            clearTransactions: "{{ route('api.kasir.transactions.clear') }}",
            products: "{{ route('api.kasir.products.index') }}",
            productsBase: "{{ url('/api/kasir/products') }}"
        };
    </script>
    <script src="{{ asset('js/kasir.js') }}"></script>
</body>
</html>
