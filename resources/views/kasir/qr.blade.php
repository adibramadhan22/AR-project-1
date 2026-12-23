<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Coffee Shop — Generator QR Meja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.15/index.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            .qr-card  { break-inside: avoid; page-break-inside: avoid; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-stone-100 min-h-screen">

    <!-- Header -->
    <header class="relative bg-gradient-to-r from-stone-950 via-stone-900 to-stone-800 text-white px-5 py-4 flex justify-between items-center shadow-2xl no-print">
        <div class="absolute inset-0 pointer-events-none" style="background-image:radial-gradient(circle,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:28px 28px;"></div>
        <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-70"></div>

        <div class="flex items-center gap-4 relative">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-amber-700 flex flex-col items-center justify-center shadow-xl ring-1 ring-white/10 overflow-hidden p-1.5">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                    <line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                </svg>
                <span class="text-white text-[8px] font-black tracking-[0.14em] leading-none mt-0.5">AR</span>
            </div>
            <div>
                <h1 class="text-base font-extrabold text-white leading-none">Generator QR Meja</h1>
                <p class="text-stone-400 text-xs mt-0.5">AR Coffee Shop</p>
            </div>
        </div>

        <a href="{{ route('kasir.index') }}" class="relative flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-700 text-stone-400 text-xs font-semibold hover:bg-stone-700 hover:text-white transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Panel
        </a>
    </header>

    <!-- Controls -->
    <div class="no-print max-w-2xl mx-auto mt-8 px-4">
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h2 class="font-bold text-stone-800 text-lg mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                Pengaturan QR Code
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">URL Menu</label>
                    <input id="base-url" type="text" placeholder="contoh: http://127.0.0.1:8080/menu" value="{{ $menuUrl }}"
                        class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 text-sm font-mono">
                    <p class="text-xs text-stone-400 mt-1">QR code akan encode URL ini + <code class="bg-stone-100 px-1 rounded">?table=N</code></p>
                </div>
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">Meja Dari</label>
                        <input id="table-from" type="number" value="1" min="1" max="50"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 text-sm text-center font-bold">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1.5">Meja Sampai</label>
                        <input id="table-to" type="number" value="10" min="1" max="50"
                            class="w-full px-3 py-2.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-800 text-sm text-center font-bold">
                    </div>
                </div>
                <div class="flex gap-3">
                    <button id="btn-generate" type="button" class="flex-1 bg-amber-600 text-white py-3 rounded-xl font-bold hover:bg-amber-700 active:scale-95 transition shadow-lg shadow-amber-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Generate QR Code
                    </button>
                    <button id="btn-print" type="button" class="px-4 py-3 rounded-xl border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak Semua
                    </button>
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/>
            </svg>
            <div class="text-sm text-amber-800">
                <p class="font-bold mb-0.5">Cara penggunaan:</p>
                <ol class="text-amber-700 space-y-0.5 list-decimal list-inside text-xs">
                    <li>Isi URL menu sesuai dengan alamat website / IP lokal server Laravel Anda</li>
                    <li>Tentukan nomor meja yang ingin dibuat QR-nya</li>
                    <li>Klik <strong>Generate QR Code</strong> lalu cetak</li>
                    <li>Tempel QR code ini di setiap meja yang sesuai</li>
                    <li>Pelanggan scan QR &rarr; langsung ke halaman pesan dan otomatis tersimpan ke database MySQL</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- QR Cards Grid -->
    <div id="qr-output" class="max-w-5xl mx-auto px-4 pb-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>

    <script>
        (function () {
            var inp = document.getElementById('base-url');
            if (inp && window.location && window.location.origin) {
                inp.value = window.location.origin + '/menu';
            }
        })();

        function generate() {
            var baseUrl = document.getElementById('base-url').value.trim().replace(/\/$/, '');
            var from    = parseInt(document.getElementById('table-from').value) || 1;
            var to      = parseInt(document.getElementById('table-to').value)   || 10;
            var out     = document.getElementById('qr-output');
            out.innerHTML = '';

            if (from > to) { alert('Nomor meja awal harus lebih kecil dari nomor meja akhir'); return; }
            if (to - from > 49) { alert('Maksimal 50 meja sekaligus'); return; }

            for (var t = from; t <= to; t++) {
                var url = baseUrl + '?table=' + t;

                var wrapper = document.createElement('div');
                wrapper.className = 'qr-card bg-white rounded-2xl p-4 shadow-lg flex flex-col items-center text-center border border-stone-100';

                var brandDiv = document.createElement('div');
                brandDiv.className = 'w-full mb-3 pb-2 border-b border-stone-100 flex items-center gap-2';
                brandDiv.innerHTML =
                    '<div class="w-7 h-7 rounded-lg bg-gradient-to-br from-amber-400 to-amber-700 flex flex-col items-center justify-center shadow-md shrink-0">' +
                        '<svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1"/>' +
                            '<path stroke-linecap="round" stroke-linejoin="round" d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>' +
                        '</svg>' +
                    '</div>' +
                    '<div class="text-left">' +
                        '<p class="text-xs font-black text-stone-800 leading-none">AR Coffee</p>' +
                        '<p class="text-[9px] text-stone-400 leading-none">Self Order</p>' +
                    '</div>';
                wrapper.appendChild(brandDiv);

                var qrDiv = document.createElement('div');
                qrDiv.className = 'my-2';
                qrDiv.id = 'qr-canvas-' + t;
                wrapper.appendChild(qrDiv);

                var label = document.createElement('div');
                label.className = 'mt-2 bg-amber-600 text-white font-black text-xl w-full py-2 rounded-xl';
                label.textContent = 'MEJA ' + t;
                wrapper.appendChild(label);

                var instruction = document.createElement('p');
                instruction.className = 'text-[10px] text-stone-400 mt-1.5 leading-snug';
                instruction.textContent = 'Scan untuk memesan';
                wrapper.appendChild(instruction);

                var urlPrint = document.createElement('p');
                urlPrint.className = 'font-mono text-[8px] text-stone-300 mt-1 break-all';
                urlPrint.textContent = url;
                wrapper.appendChild(urlPrint);

                out.appendChild(wrapper);

                (function (tableNum, containerId, qrUrl) {
                    new QRCode(document.getElementById(containerId), {
                        text: qrUrl,
                        width: 140,
                        height: 140,
                        colorDark: '#1c1917',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.M
                    });
                })(t, 'qr-canvas-' + t, url);
            }
        }

        document.getElementById('btn-generate').addEventListener('click', generate);
        document.getElementById('btn-print').addEventListener('click', function () { window.print(); });
        window.addEventListener('DOMContentLoaded', generate);
    </script>
</body>
</html>
