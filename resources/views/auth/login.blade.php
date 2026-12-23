<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AR Coffee Shop — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .login-card { animation: fadeSlideUp 0.4s cubic-bezier(0.34,1.3,0.64,1) forwards; }
    </style>
</head>
<body class="bg-stone-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm login-card">

        <!-- Brand header -->
        <div class="relative bg-gradient-to-br from-stone-950 via-stone-900 to-stone-800 rounded-2xl p-7 mb-4 text-center shadow-2xl overflow-hidden">
            <div class="absolute inset-0 pointer-events-none" style="background-image:radial-gradient(circle,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:28px 28px;"></div>
            <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-60"></div>
            <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-40 h-40 bg-amber-600 opacity-[0.08] blur-3xl pointer-events-none rounded-full"></div>
            <div class="relative">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-700 flex flex-col items-center justify-center mx-auto mb-4 shadow-xl shadow-amber-900/50 ring-1 ring-white/10">
                    <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                        <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                    </svg>
                    <span class="text-white text-[9px] font-black tracking-[0.14em] leading-none mt-0.5">AR</span>
                </div>
                <h1 class="text-white font-black text-2xl tracking-tight">AR Coffee Shop</h1>
                <p class="text-stone-400 text-sm mt-1">Sistem Kasir Modern</p>
            </div>
        </div>

        <!-- Login card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

            <!-- Tab switcher -->
            <div class="flex border-b border-stone-100 relative">
                <button id="tab-kasir-btn" type="button" class="flex-1 py-4 text-sm font-bold text-amber-600 relative transition-colors">
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Kasir
                    </span>
                    <div id="indicator-kasir" class="absolute bottom-0 left-0 right-0 h-0.5 bg-amber-600"></div>
                </button>
                <button id="tab-customer-btn" type="button" class="flex-1 py-4 text-sm font-bold text-stone-400 relative transition-colors">
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Pelanggan
                    </span>
                    <div id="indicator-customer" class="absolute bottom-0 left-0 right-0 h-0.5 bg-amber-600 hidden"></div>
                </button>
            </div>

            <!-- KASIR FORM -->
            <form id="form-kasir" action="{{ route('login.kasir') }}" method="POST" class="p-6">
                @csrf
                <p class="text-xs text-stone-400 mb-5 text-center">Masuk dengan akun kasir Anda</p>
                <div class="space-y-4 mb-5">
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">ID Kasir</label>
                        <input id="kasir-username" name="username" type="text" value="{{ old('username') }}" placeholder="Masukkan ID kasir" required
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 font-medium placeholder:text-stone-300 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="kasir-password" name="password" type="password" placeholder="&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;" required
                                class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 font-medium placeholder:text-stone-300 transition pr-10">
                            <button type="button" id="toggle-pwd" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600">
                                <svg id="eye-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div id="kasir-error" class="{{ $errors->has('kasir_login') ? 'flex' : 'hidden' }} items-center gap-2 text-red-600 text-sm bg-red-50 border border-red-100 p-3 rounded-xl mb-4">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span id="kasir-error-text">{{ $errors->first('kasir_login') ?: 'ID kasir atau kata sandi salah.' }}</span>
                </div>
                <button id="btn-kasir-login" type="submit" class="w-full bg-amber-600 text-white py-3 rounded-xl font-bold hover:bg-amber-700 active:scale-95 transition shadow-lg shadow-amber-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/>
                    </svg>
                    Masuk sebagai Kasir
                </button>
                <p class="text-center text-xs text-stone-300 mt-4">Demo: ID <span class="font-mono font-bold text-stone-400">admin</span> / Sandi <span class="font-mono font-bold text-stone-400">kasir123</span></p>
            </form>

            <!-- CUSTOMER FORM -->
            <form id="form-customer" action="{{ route('login.customer') }}" method="POST" class="p-6 hidden">
                @csrf
                <p class="text-xs text-stone-400 mb-5 text-center">Masukkan nama &amp; nomor meja untuk mulai memesan</p>
                <div class="space-y-4 mb-5">
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">Nama Anda</label>
                        <input id="customer-name-input" name="customer_name" type="text" placeholder="Contoh: Budi Santoso"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 font-medium placeholder:text-stone-300 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">Nomor Meja</label>
                        <input id="customer-table-input" name="table_number" type="text" placeholder="Contoh: 5"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 font-medium placeholder:text-stone-300 transition">
                    </div>
                </div>
                <div id="customer-error" class="hidden flex items-center gap-2 text-red-600 text-sm bg-red-50 border border-red-100 p-3 rounded-xl mb-4">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>Nama dan nomor meja wajib diisi.</span>
                </div>
                <button id="btn-customer-login" type="submit" class="w-full bg-amber-600 text-white py-3 rounded-xl font-bold hover:bg-amber-700 active:scale-95 transition shadow-lg shadow-amber-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Masuk &amp; Pesan Menu
                </button>
            </form>
        </div>

        <div class="text-center mt-5 space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-amber-600 transition">
                &larr; Kembali ke Halaman Depan
            </a>
            <p class="text-xs text-stone-400">&copy; {{ date('Y') }} AR Coffee Shop</p>
        </div>
    </div>

    <script>
        const tabKasirBtn = document.getElementById('tab-kasir-btn');
        const tabCustBtn  = document.getElementById('tab-customer-btn');
        const formKasir   = document.getElementById('form-kasir');
        const formCust    = document.getElementById('form-customer');

        function showTab(tab) {
            const isKasir = tab === 'kasir';
            tabKasirBtn.className = 'flex-1 py-4 text-sm font-bold relative transition-colors ' + (isKasir ? 'text-amber-600' : 'text-stone-400');
            tabCustBtn.className  = 'flex-1 py-4 text-sm font-bold relative transition-colors ' + (!isKasir ? 'text-amber-600' : 'text-stone-400');
            document.getElementById('indicator-kasir').classList.toggle('hidden', !isKasir);
            document.getElementById('indicator-customer').classList.toggle('hidden', isKasir);
            formKasir.classList.toggle('hidden', !isKasir);
            formCust.classList.toggle('hidden', isKasir);
        }

        tabKasirBtn.addEventListener('click', () => showTab('kasir'));
        tabCustBtn.addEventListener('click', () => showTab('customer'));

        document.getElementById('toggle-pwd').addEventListener('click', () => {
            const inp  = document.getElementById('kasir-password');
            const icon = document.getElementById('eye-icon');
            const isText = inp.type === 'text';
            inp.type = isText ? 'password' : 'text';
            icon.innerHTML = isText
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
        });

        formCust.addEventListener('submit', (e) => {
            const name  = document.getElementById('customer-name-input').value.trim();
            const table = document.getElementById('customer-table-input').value.trim();
            const errEl = document.getElementById('customer-error');
            if (!name || !table) {
                e.preventDefault();
                errEl.classList.remove('hidden');
            } else {
                errEl.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
