@php
    $shouldOpenAuth = !empty($openAuthModal) || $errors->any();
    $authMode = $initialAuthMode ?? session('auth_mode', 'login');
    if ($authMode === 'customer') {
        $authMode = 'login';
    }
@endphp

<!-- STAFF-ONLY AUTH MODAL OVERLAY (Khusus Admin & Kasir — Terpisah dari Pelanggan) -->
<div id="auth-modal" class="fixed inset-0 bg-slate-900/35 backdrop-blur-[1.5px] flex items-center justify-center z-50 p-4 {{ $shouldOpenAuth ? '' : 'hidden' }}" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
    <div class="modal-content bg-white rounded-2xl w-full max-w-[400px] p-6 sm:p-7 shadow-[0_24px_60px_rgba(15,23,42,0.18)] border border-stone-100 relative">

        <!-- Close Button (X) -->
        <button type="button" id="btn-close-auth-modal" aria-label="Tutup"
            class="absolute top-5 right-5 w-8 h-8 rounded-lg flex items-center justify-center text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- ========================================== -->
        <!-- VIEW 1: SIGN IN ADMIN / KASIR              -->
        <!-- ========================================== -->
        <div id="auth-view-login" class="{{ $authMode === 'login' ? '' : 'hidden' }}">
            <div class="pr-8 mb-5">
                <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-amber-600 bg-amber-50 border border-amber-200/70 px-2.5 py-0.5 rounded-full mb-2">
                    Portal Admin &amp; Kasir
                </div>
                <h2 id="auth-modal-title" class="text-[18px] font-bold text-stone-900 tracking-tight">
                    Sign in to AR Coffee POS
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Khusus staf kasir &amp; admin untuk mengelola pesanan.
                </p>
            </div>

            <!-- Top Quick Fill Demo Admin Button -->
            <button type="button" id="btn-quick-demo-login"
                class="w-full py-2.5 px-4 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 font-semibold text-xs sm:text-[13px] flex items-center justify-center gap-2.5 transition shadow-2xs">
                <span class="w-5 h-5 rounded-md bg-stone-900 text-amber-400 flex items-center justify-center shrink-0 text-[10px] font-black">
                    AR
                </span>
                <span>Gunakan Akun Demo Admin</span>
            </button>

            <!-- Divider OR -->
            <div class="relative flex items-center my-5">
                <div class="flex-grow border-t border-stone-200"></div>
                <span class="shrink-0 mx-3 text-[11px] font-semibold text-stone-400 uppercase tracking-wider">OR</span>
                <div class="flex-grow border-t border-stone-200"></div>
            </div>

            <!-- Kasir Sign In Form -->
            <form id="kasir-login-form" action="{{ route('login.kasir') }}" method="POST" class="space-y-4">
                @csrf

                @if ($errors->has('kasir_login'))
                    <div class="flex items-center gap-2 text-red-600 text-xs bg-red-50 border border-red-100 px-3.5 py-2.5 rounded-xl">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ $errors->first('kasir_login') }}</span>
                    </div>
                @endif

                <!-- EMAIL / ID KASIR -->
                <div>
                    <label for="login-identifier" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                        EMAIL / ID KASIR
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input id="login-identifier" name="login" type="text"
                            value="{{ old('login') }}"
                            placeholder="admin@arcoffee.local atau admin" required autocomplete="username"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                    </div>
                </div>

                <!-- PASSWORD -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="login-password" class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider">
                            PASSWORD
                        </label>
                        <span class="text-[11px] text-stone-400">Demo: <code class="font-mono text-stone-600">kasir123</code></span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="login-password" name="password" type="password"
                            placeholder="&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;&#x2022;" required autocomplete="current-password"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                        <button type="button" id="btn-toggle-login-pwd" aria-label="Tampilkan password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 transition">
                            <svg id="login-eye-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Gradient Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 mt-1 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:via-amber-600 hover:to-orange-700 text-white font-bold text-sm shadow-[0_10px_24px_-6px_rgba(217,119,6,0.55)] flex items-center justify-center gap-2 transition active:scale-[0.99]">
                    <span>Sign In Kasir</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <!-- Footer Link -->
            <div class="text-center text-xs text-stone-400 mt-5 space-y-2">
                <p>
                    Tambah staf kasir baru?
                    <button type="button" id="btn-switch-register" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                        Create account
                    </button>
                </p>
                <p class="pt-2 border-t border-stone-100 text-[11px]">
                    Anda pelanggan ingin memesan kopi?
                    <a href="{{ route('customer.entry') }}" class="font-bold text-amber-600 hover:underline">Pesan tanpa login &rarr;</a>
                </p>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- VIEW 2: CREATE ACCOUNT KASIR (MySQL)       -->
        <!-- ========================================== -->
        <div id="auth-view-register" class="{{ $authMode === 'register' ? '' : 'hidden' }}">
            <div class="pr-8 mb-5">
                <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-amber-600 bg-amber-50 border border-amber-200/70 px-2.5 py-0.5 rounded-full mb-2">
                    Registrasi Staf
                </div>
                <h2 class="text-[18px] font-bold text-stone-900 tracking-tight">
                    Buat Akun Kasir / Admin
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Akun staf baru akan disimpan ke tabel <code class="bg-stone-100 px-1 rounded">users</code> MySQL.
                </p>
            </div>

            <form action="{{ route('register.kasir') }}" method="POST" class="space-y-3.5">
                @csrf

                @if ($errors->any() && !$errors->has('kasir_login'))
                    <div class="text-red-600 text-xs bg-red-50 border border-red-100 px-3.5 py-2.5 rounded-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">NAMA STAF</label>
                    <input name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Rina Barista"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">ID KASIR</label>
                        <input name="username" type="text" value="{{ old('username') }}" required placeholder="kasir2"
                            class="w-full px-3 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">EMAIL</label>
                        <input name="email" type="email" value="{{ old('email') }}" required placeholder="rina@arcoffee.local"
                            class="w-full px-3 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-stone-700 uppercase tracking-wider mb-1">PASSWORD</label>
                    <input name="password" type="password" required minlength="6" placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#eef2f9] border border-transparent focus:bg-white focus:border-amber-500 focus:outline-none text-stone-800 text-sm font-medium placeholder:text-stone-400 transition">
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 mt-1 rounded-xl bg-gradient-to-r from-amber-600 via-amber-500 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white font-bold text-sm shadow-[0_10px_24px_-6px_rgba(217,119,6,0.55)] flex items-center justify-center gap-2 transition">
                    <span>Create Account</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <p class="text-center text-xs text-stone-400 mt-5">
                Sudah punya akun kasir?
                <button type="button" class="btn-back-to-login font-semibold text-blue-600 hover:underline">
                    Sign in
                </button>
            </p>
        </div>

    </div>
</div>

<script>
    (function () {
        const authModal = document.getElementById('auth-modal');
        const viewLogin = document.getElementById('auth-view-login');
        const viewRegister = document.getElementById('auth-view-register');

        function setAuthView(mode) {
            viewLogin.classList.toggle('hidden', mode !== 'login');
            viewRegister.classList.toggle('hidden', mode !== 'register');
        }

        window.openAuthModal = function (mode) {
            setAuthView(mode || 'login');
            authModal.classList.remove('hidden');
        };

        window.closeAuthModal = function () {
            authModal.classList.add('hidden');
            if (window.location.pathname === '/login' || window.location.pathname === '/kasir/login') {
                window.history.replaceState({}, '', '{{ route('home') }}');
            }
        };

        document.querySelectorAll('[data-open-auth]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                window.openAuthModal(btn.getAttribute('data-open-auth') || 'login');
            });
        });

        document.getElementById('btn-close-auth-modal').addEventListener('click', window.closeAuthModal);
        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) window.closeAuthModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !authModal.classList.contains('hidden')) {
                window.closeAuthModal();
            }
        });

        document.getElementById('btn-switch-register').addEventListener('click', () => setAuthView('register'));
        document.querySelectorAll('.btn-back-to-login').forEach(btn => {
            btn.addEventListener('click', () => setAuthView('login'));
        });

        // Quick fill demo admin credentials
        document.getElementById('btn-quick-demo-login').addEventListener('click', () => {
            document.getElementById('login-identifier').value = 'admin@arcoffee.local';
            document.getElementById('login-password').value = 'kasir123';
            document.getElementById('login-password').focus();
        });

        // Show / hide password
        document.getElementById('btn-toggle-login-pwd').addEventListener('click', () => {
            const inp = document.getElementById('login-password');
            const icon = document.getElementById('login-eye-icon');
            const isText = inp.type === 'text';
            inp.type = isText ? 'password' : 'text';
            icon.innerHTML = isText
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
        });
    })();
</script>
