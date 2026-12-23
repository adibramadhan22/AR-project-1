<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Coffee Shop — Mulai Pesan (Pelanggan)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            background-image: none;
        }
        .table-chip.selected {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
            box-shadow: 0 6px 16px -4px rgba(217, 119, 6, 0.45);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-stone-900 antialiased p-4 sm:p-6">

    <!-- Top Simple Brand Bar -->
    <div class="max-w-4xl w-full mx-auto flex items-center justify-between pt-1">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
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

        <a href="{{ route('menu.index') }}" class="text-xs sm:text-sm font-semibold text-stone-500 hover:text-amber-600 transition">
            Lihat Menu Langsung &rarr;
        </a>
    </div>

    <!-- Center Customer Card (No Password, Super Easy) -->
    <main class="my-8 w-full max-w-[440px] mx-auto">
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-[0_20px_50px_rgba(15,23,42,0.08)] border border-stone-200/80">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200/70 text-amber-700 text-[11px] font-bold uppercase tracking-wider mb-4">
                <span>&#x2615; Self-Order Pelanggan</span>
            </div>

            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight">
                Selamat Datang!
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1 mb-6">
                Tidak perlu daftar akun atau kata sandi. Cukup isi nama &amp; pilih meja Anda untuk mulai memesan.
            </p>

            @if ($errors->any())
                <div class="mb-4 text-xs text-red-600 bg-red-50 border border-red-100 px-3.5 py-2.5 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.customer') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Step 1: Nama -->
                <div>
                    <label for="cust-name" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        1. NAMA PEMESAN
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input id="cust-name" name="customer_name" type="text" required
                            value="{{ old('customer_name', $customerName) }}"
                            placeholder="Contoh: Budi" autocomplete="name"
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-900 text-sm font-semibold placeholder:text-stone-400 placeholder:font-normal transition">
                    </div>
                </div>

                <!-- Step 2: Pilih Meja (1-Tap Grid + Take Away + Custom) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="cust-table" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider">
                            2. PILIH NOMOR MEJA
                        </label>
                        <span class="text-[11px] text-stone-400">Ketuk salah satu</span>
                    </div>

                    <!-- Quick Tap Grid -->
                    <div class="grid grid-cols-4 gap-2 mb-2.5" id="table-chips">
                        @for ($i = 1; $i <= 12; $i++)
                            <button type="button" data-table="{{ $i }}"
                                class="table-chip py-2.5 rounded-xl border border-stone-200 bg-white hover:border-amber-400 hover:bg-amber-50/50 text-xs font-bold text-stone-700 transition">
                                Meja {{ $i }}
                            </button>
                        @endfor
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-table="Take Away"
                            class="table-chip py-2.5 px-3 rounded-xl border border-stone-200 bg-white hover:border-amber-400 hover:bg-amber-50/50 text-xs font-bold text-stone-700 flex items-center justify-center gap-1.5 transition">
                            <span>&#x1F6CD;&#xFE0F; Take Away / Bungkus</span>
                        </button>
                        <input id="cust-table" name="table_number" type="text" required
                            value="{{ old('table_number', $customerTable) }}"
                            placeholder="Meja lain (mis: 15)"
                            class="px-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-900 text-xs font-bold text-center placeholder:text-stone-400 placeholder:font-normal transition">
                    </div>
                </div>

                <!-- Big Submit CTA -->
                <button type="submit"
                    class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm shadow-[0_12px_28px_-6px_rgba(217,119,6,0.55)] flex items-center justify-center gap-2 transition active:scale-[0.99]">
                    <span>Lanjut Pilih Menu Kopi</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>
        </div>
    </main>

    <!-- Bottom Footer (Discreet Staff Link Separated) -->
    <footer class="text-center text-xs text-stone-400 pb-2">
        <span>&copy; {{ date('Y') }} AR Coffee Shop</span>
        <span class="mx-2">&bull;</span>
        <a href="{{ route('kasir.login') }}" class="text-stone-400 hover:text-stone-600 underline">
            Portal Staf / Kasir
        </a>
    </footer>

    <script>
        const tableInput = document.getElementById('cust-table');
        const chips = document.querySelectorAll('.table-chip');

        function syncChipHighlight(val) {
            chips.forEach(chip => {
                chip.classList.toggle('selected', chip.dataset.table === String(val).trim());
            });
        }

        chips.forEach(chip => {
            chip.addEventListener('click', () => {
                tableInput.value = chip.dataset.table;
                syncChipHighlight(chip.dataset.table);
            });
        });

        tableInput.addEventListener('input', () => {
            syncChipHighlight(tableInput.value);
        });

        syncChipHighlight(tableInput.value);
        document.getElementById('cust-name').focus();
    </script>
</body>
</html>
