const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let pendingOrders = [];
let transactionsCache = [];
let productsCache = [];
let knownOrderIds = new Set();
let isFirstFetch = true;

/* BroadcastChannel untuk notifikasi instan jika dibuka di browser yang sama */
const orderChannel = new BroadcastChannel('ar_coffee_orders');
orderChannel.onmessage = (e) => {
    if (e.data && e.data.type === 'ORDER_PAID') {
        fetchOrders();
    }
};

/* Helpers */
function formatRupiah(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
}

function showToast(message, type) {
    type = type || 'success';
    const container = document.getElementById('toast-container');
    const icons = { success: '✓', error: '✕', warning: '⚠️' };
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<span>' + (icons[type] || '•') + '</span><span>' + escapeHtml(message) + '</span>';
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'toastFadeOut 0.3s ease-in forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

async function apiFetch(url, options = {}) {
    const headers = Object.assign({
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
    }, options.headers || {});

    const response = await fetch(url, Object.assign({}, options, { headers }));
    if (response.status === 401 || response.status === 419) {
        window.location.reload();
        return null;
    }
    const data = await response.json();
    if (!response.ok) {
        throw new Error(data.message || 'Terjadi kesalahan server');
    }
    return data;
}

/* Pesanan Masuk (Polling Database MySQL) */
async function fetchOrders() {
    try {
        const data = await apiFetch(window.KASIR_ROUTES.orders, { method: 'GET' });
        if (!data) return;

        const incoming = data.orders || [];

        if (!isFirstFetch) {
            incoming.forEach(ord => {
                if (!knownOrderIds.has(ord.id) && ord.status === 'paid') {
                    showToast('Pesanan baru: ' + ord.customerName + ' — Meja ' + ord.tableNumber, 'success');
                }
            });
        }

        knownOrderIds = new Set(incoming.map(o => o.id));
        isFirstFetch = false;
        pendingOrders = incoming;

        updatePesananBadge();
        updateStats();
        renderPendingOrders();
    } catch (err) {
        console.error('Gagal memuat pesanan:', err);
    }
}

function updatePesananBadge() {
    const badge = document.getElementById('pesanan-badge');
    if (!badge) return;
    const n = pendingOrders.filter(o => o.status === 'paid').length;
    badge.textContent = n;
    badge.classList.toggle('hidden', n === 0);
}

function updateStats() {
    const c = pendingOrders.reduce((a, o) => {
        if (o.status === 'paid') a.paid++;
        else if (o.status === 'processing') a.processing++;
        else if (o.status === 'done') a.done++;
        return a;
    }, { paid: 0, processing: 0, done: 0 });
    const sN = document.getElementById('stat-new');
    const sP = document.getElementById('stat-processing');
    const sD = document.getElementById('stat-done');
    if (sN) sN.textContent = c.paid;
    if (sP) sP.textContent = c.processing;
    if (sD) sD.textContent = c.done;
}

function getTimeAgo(date) {
    const s = Math.floor((new Date() - date) / 1000);
    if (s < 60) return 'Baru saja';
    if (s < 3600) return Math.floor(s / 60) + ' mnt lalu';
    return Math.floor(s / 3600) + ' jam lalu';
}

function renderPendingOrders() {
    const list = document.getElementById('pending-orders-list');
    if (!list) return;

    if (pendingOrders.length === 0) {
        list.innerHTML = '<div class="text-center py-20 px-4 bg-white rounded-2xl shadow-sm">' +
            '<div class="text-6xl mb-4 opacity-20">&#x1F4CB;</div>' +
            '<p class="text-stone-400 font-medium text-lg">Belum ada pesanan masuk</p>' +
            '<p class="text-stone-300 text-sm mt-1">Pesanan dari pelanggan akan tersimpan di MySQL &amp; muncul otomatis di sini</p></div>';
        return;
    }

    const statusConfig = {
        paid:       { label: 'Lunas — Belum Diproses', pill: 'bg-amber-100 text-amber-700 border border-amber-200', dot: 'bg-amber-500',               border: 'border-amber-500' },
        processing: { label: 'Sedang Disiapkan',       pill: 'bg-blue-100 text-blue-700 border border-blue-200',    dot: 'bg-blue-500 animate-pulse', border: 'border-blue-500' },
        done:       { label: 'Selesai',                pill: 'bg-green-100 text-green-700 border border-green-200', dot: 'bg-green-500',               border: 'border-green-500' }
    };

    list.innerHTML = '';
    const sorted = [
        ...pendingOrders.filter(o => o.status !== 'done'),
        ...pendingOrders.filter(o => o.status === 'done')
    ];

    sorted.forEach(ord => {
        const s = statusConfig[ord.status] || statusConfig.paid;
        const timeAgo = getTimeAgo(new Date(ord.createdAt));
        const itemsList = (ord.items || []).map(i =>
            '<span class="inline-flex items-center gap-1 bg-white border border-stone-200 px-2 py-0.5 rounded-full text-xs">' +
            '<span class="font-bold text-stone-800">' + escapeHtml(i.name) + '</span>' +
            '<span class="text-stone-400">x' + Number(i.qty) + '</span></span>'
        ).join('');

        const iconPrint = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>';
        const iconCheck = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
        const iconBolt  = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';

        let actions = '';
        if (ord.status === 'paid') {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="processOrder(\'' + escapeHtml(ord.id) + '\')" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-bold text-sm hover:bg-blue-700 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconBolt + ' Mulai Siapkan</button>' +
                '<button onclick="printOrderReceipt(\'' + escapeHtml(ord.id) + '\')" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center gap-1.5">' + iconPrint + ' Struk</button>' +
                '</div>';
        } else if (ord.status === 'processing') {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="doneOrder(\'' + escapeHtml(ord.id) + '\')" class="flex-1 bg-green-600 text-white py-2 rounded-lg font-bold text-sm hover:bg-green-700 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconCheck + ' Tandai Selesai</button>' +
                '<button onclick="printOrderReceipt(\'' + escapeHtml(ord.id) + '\')" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center gap-1.5">' + iconPrint + ' Struk</button>' +
                '</div>';
        } else {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="printOrderReceipt(\'' + escapeHtml(ord.id) + '\')" class="w-full py-2 rounded-lg border border-stone-200 text-stone-500 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconPrint + ' Cetak Ulang Struk</button>' +
                '</div>';
        }

        const card = document.createElement('div');
        card.className = 'bg-white rounded-xl shadow-sm p-4 border-l-4 ' + s.border + ' mb-3';
        card.innerHTML =
            '<div class="flex justify-between items-start">' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex items-center gap-2 flex-wrap mb-1">' +
                        '<span class="font-mono text-xs text-stone-400">' + escapeHtml(ord.id) + '</span>' +
                        '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold ' + s.pill + '">' +
                            '<span class="w-1.5 h-1.5 rounded-full ' + s.dot + ' inline-block"></span>' + s.label +
                        '</span>' +
                    '</div>' +
                    '<div class="font-black text-stone-800 text-lg leading-tight">' + escapeHtml(ord.customerName) + '</div>' +
                    '<div class="text-stone-500 text-sm">Meja ' + escapeHtml(ord.tableNumber) + '</div>' +
                '</div>' +
                '<div class="text-right shrink-0 ml-4">' +
                    '<div class="font-black text-amber-700 text-xl">' + formatRupiah(ord.total) + '</div>' +
                    '<div class="text-xs text-stone-400 mt-0.5">' + timeAgo + '</div>' +
                '</div>' +
            '</div>' +
            '<div class="flex flex-wrap gap-1.5 mt-3">' + itemsList + '</div>' +
            actions;
        list.appendChild(card);
    });
}

async function processOrder(orderId) {
    await updateOrderStatus(orderId, 'processing', 'Pesanan sedang disiapkan');
}

async function doneOrder(orderId) {
    await updateOrderStatus(orderId, 'done', 'Pesanan selesai!');
}

async function updateOrderStatus(orderId, status, toastMsg) {
    try {
        await apiFetch(window.KASIR_ROUTES.orderStatusBase + '/' + encodeURIComponent(orderId) + '/status', {
            method: 'PATCH',
            body: JSON.stringify({ status })
        });
        pendingOrders = pendingOrders.map(o => o.id === orderId ? Object.assign({}, o, { status }) : o);
        updatePesananBadge();
        updateStats();
        renderPendingOrders();
        showToast(toastMsg, 'success');
    } catch (err) {
        showToast(err.message, 'error');
    }
}

function printOrderReceipt(orderId) {
    const ord = pendingOrders.find(o => o.id === orderId);
    if (ord) {
        showReceipt(ord.id, ord.customerName, ord.tableNumber, ord.total, ord.items, ord.createdAt);
        return;
    }
    const tx = transactionsCache.find(t => t.id === orderId);
    if (tx) {
        showReceipt(tx.id, tx.customer_name, tx.table_number, tx.total, tx.items, tx.date);
    }
}

/* Struk */
function showReceipt(orderId, customerName, tableNumber, total, items, dateStr) {
    const content = document.getElementById('receipt-content');
    const itemsHtml = (items || []).map(i =>
        '<div class="flex justify-between"><span>' + escapeHtml(i.name) + ' x' + Number(i.qty) + '</span><span>' + formatRupiah(i.price * i.qty) + '</span></div>'
    ).join('');
    const formattedDate = dateStr ? new Date(dateStr).toLocaleString('id-ID') : new Date().toLocaleString('id-ID');

    content.innerHTML =
        '<div class="flex justify-between text-xs text-stone-500 mb-2"><span class="font-mono">' + escapeHtml(orderId) + '</span><span>' + formattedDate + '</span></div>' +
        '<div class="text-xs text-stone-600 mb-1">Pelanggan: <strong>' + escapeHtml(customerName) + '</strong></div>' +
        '<div class="text-xs text-stone-600 mb-3">Meja: <strong>' + escapeHtml(tableNumber) + '</strong></div>' +
        '<div class="receipt-divider"></div>' +
        itemsHtml +
        '<div class="receipt-divider"></div>' +
        '<div class="flex justify-between font-bold text-base"><span>TOTAL</span><span>' + formatRupiah(total) + '</span></div>' +
        '<div class="text-center mt-3 text-xs text-green-600 font-bold bg-green-50 py-1 rounded">&#x2713; LUNAS</div>';

    document.getElementById('receipt-modal').classList.remove('hidden');
}

/* Riwayat Transaksi */
async function loadTransactions() {
    const tbody = document.getElementById('transaction-table-body');
    try {
        const data = await apiFetch(window.KASIR_ROUTES.transactions, { method: 'GET' });
        if (!data) return;
        const txs = data.transactions || [];
        transactionsCache = txs;
        tbody.innerHTML = '';

        if (txs.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="p-8 text-center text-stone-400">Belum ada transaksi</td></tr>';
            return;
        }

        txs.forEach(t => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-amber-50 transition';
            const sc = t.status === 'Paid' ? 'status-paid' : t.status === 'Failed' ? 'status-failed' : 'status-pending';
            tr.innerHTML =
                '<td class="p-3 font-mono text-xs text-stone-500">' + escapeHtml(t.id) + '</td>' +
                '<td class="p-3 font-medium">' + escapeHtml(t.customer_name) + '</td>' +
                '<td class="p-3">Meja ' + escapeHtml(t.table_number) + '</td>' +
                '<td class="p-3 font-bold text-amber-700">' + formatRupiah(t.total) + '</td>' +
                '<td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-bold ' + sc + '">' + escapeHtml(t.status) + '</span></td>' +
                '<td class="p-3 text-xs text-stone-500">' + new Date(t.date).toLocaleString('id-ID') + '</td>' +
                '<td class="p-3 text-right"><button onclick="printOrderReceipt(\'' + escapeHtml(t.id) + '\')" class="px-2.5 py-1 rounded-lg border border-stone-200 text-xs font-semibold text-stone-600 hover:bg-white">Struk</button></td>';
            tbody.appendChild(tr);
        });
    } catch (err) {
        showToast(err.message, 'error');
    }
}

/* Kelola Menu (CRUD Products MySQL) */
async function loadProducts() {
    const grid = document.getElementById('products-grid');
    try {
        const data = await apiFetch(window.KASIR_ROUTES.products, { method: 'GET' });
        if (!data) return;
        productsCache = data.products || [];
        grid.innerHTML = '';

        if (productsCache.length === 0) {
            grid.innerHTML = '<div class="col-span-full text-center py-12 text-stone-400">Belum ada menu di database.</div>';
            return;
        }

        productsCache.forEach(p => {
            const card = document.createElement('div');
            card.className = 'flex gap-3 p-3 rounded-xl border border-stone-200 bg-stone-50/60 items-center';
            card.innerHTML =
                '<img src="' + escapeHtml(p.image || '') + '" alt="' + escapeHtml(p.name) + '" class="w-16 h-16 rounded-lg object-cover bg-stone-200 shrink-0">' +
                '<div class="flex-1 min-w-0">' +
                    '<div class="flex items-center gap-1.5">' +
                        '<span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">' + escapeHtml(p.category) + '</span>' +
                        (p.is_active
                            ? '<span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Aktif</span>'
                            : '<span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-stone-200 text-stone-500">Nonaktif</span>') +
                    '</div>' +
                    '<h4 class="font-bold text-stone-800 text-sm truncate mt-1">' + escapeHtml(p.name) + '</h4>' +
                    '<p class="text-amber-700 font-bold text-sm">' + formatRupiah(p.price) + '</p>' +
                '</div>' +
                '<div class="flex flex-col gap-1.5 shrink-0">' +
                    '<button onclick="openEditProduct(' + p.id + ')" class="px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-xs font-semibold text-stone-700 hover:bg-stone-100">Edit</button>' +
                    '<button onclick="deleteProduct(' + p.id + ')" class="px-2.5 py-1 rounded-lg bg-white border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>' +
                '</div>';
            grid.appendChild(card);
        });
    } catch (err) {
        showToast(err.message, 'error');
    }
}

function openAddProduct() {
    document.getElementById('product-modal-title').textContent = 'Tambah Menu Baru';
    document.getElementById('prod-id').value = '';
    document.getElementById('prod-name').value = '';
    document.getElementById('prod-category').value = 'Minuman';
    document.getElementById('prod-price').value = '';
    document.getElementById('prod-image').value = '';
    document.getElementById('prod-active').checked = true;
    document.getElementById('product-modal').classList.remove('hidden');
}

function openEditProduct(id) {
    const p = productsCache.find(item => item.id === id);
    if (!p) return;
    document.getElementById('product-modal-title').textContent = 'Edit Menu';
    document.getElementById('prod-id').value = p.id;
    document.getElementById('prod-name').value = p.name;
    document.getElementById('prod-category').value = p.category;
    document.getElementById('prod-price').value = p.price;
    document.getElementById('prod-image').value = p.image || '';
    document.getElementById('prod-active').checked = !!p.is_active;
    document.getElementById('product-modal').classList.remove('hidden');
}

async function deleteProduct(id) {
    if (!confirm('Hapus menu ini dari database?')) return;
    try {
        await apiFetch(window.KASIR_ROUTES.productsBase + '/' + id, { method: 'DELETE' });
        showToast('Menu berhasil dihapus', 'success');
        loadProducts();
    } catch (err) {
        showToast(err.message, 'error');
    }
}

document.getElementById('btn-add-product').addEventListener('click', openAddProduct);
document.getElementById('btn-close-product-modal').addEventListener('click', () => {
    document.getElementById('product-modal').classList.add('hidden');
});
document.getElementById('product-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('prod-id').value;
    const payload = {
        name: document.getElementById('prod-name').value.trim(),
        category: document.getElementById('prod-category').value,
        price: parseInt(document.getElementById('prod-price').value, 10) || 0,
        image: document.getElementById('prod-image').value.trim() || null,
        is_active: document.getElementById('prod-active').checked
    };

    try {
        if (id) {
            await apiFetch(window.KASIR_ROUTES.productsBase + '/' + id, {
                method: 'PUT',
                body: JSON.stringify(payload)
            });
            showToast('Menu berhasil diperbarui', 'success');
        } else {
            await apiFetch(window.KASIR_ROUTES.products, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
            showToast('Menu baru berhasil ditambahkan', 'success');
        }
        document.getElementById('product-modal').classList.add('hidden');
        loadProducts();
    } catch (err) {
        showToast(err.message, 'error');
    }
});

/* Tab switching */
const TAB_AP = 'tab-btn relative flex items-center gap-2 px-3.5 py-2 rounded-lg bg-amber-600 text-white font-semibold text-sm transition-all hover:bg-amber-500 shadow-md shadow-amber-900/40';
const TAB_IP = 'tab-btn relative flex items-center gap-2 px-3.5 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white';
const TAB_A  = 'tab-btn flex items-center gap-2 px-3.5 py-2 rounded-lg bg-amber-600 text-white font-semibold text-sm transition-all hover:bg-amber-500 shadow-md shadow-amber-900/40';
const TAB_I  = 'tab-btn flex items-center gap-2 px-3.5 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white';

function switchTab(active) {
    document.getElementById('view-pesanan').classList.toggle('hidden', active !== 'pesanan');
    document.getElementById('view-riwayat').classList.toggle('hidden', active !== 'riwayat');
    document.getElementById('view-menu').classList.toggle('hidden', active !== 'menu');

    document.getElementById('tab-pesanan').className = active === 'pesanan' ? TAB_AP : TAB_IP;
    document.getElementById('tab-riwayat').className = active === 'riwayat' ? TAB_A : TAB_I;
    document.getElementById('tab-menu').className    = active === 'menu' ? TAB_A : TAB_I;

    if (active === 'pesanan') fetchOrders();
    if (active === 'riwayat') loadTransactions();
    if (active === 'menu')    loadProducts();
}

document.getElementById('tab-pesanan').addEventListener('click', () => switchTab('pesanan'));
document.getElementById('tab-riwayat').addEventListener('click', () => switchTab('riwayat'));
document.getElementById('tab-menu').addEventListener('click', () => switchTab('menu'));

document.getElementById('btn-clear-orders').addEventListener('click', async () => {
    try {
        await apiFetch(window.KASIR_ROUTES.clearOrders, { method: 'POST' });
        await fetchOrders();
        showToast('Pesanan selesai dibersihkan', 'success');
    } catch (err) {
        showToast(err.message, 'error');
    }
});

document.getElementById('btn-reset-history').addEventListener('click', async () => {
    if (!confirm('Hapus semua riwayat transaksi dari database? Tindakan ini tidak bisa dibatalkan.')) return;
    try {
        await apiFetch(window.KASIR_ROUTES.clearTransactions, { method: 'DELETE' });
        await loadTransactions();
        await fetchOrders();
        showToast('Riwayat transaksi berhasil dihapus', 'success');
    } catch (err) {
        showToast(err.message, 'error');
    }
});

document.getElementById('btn-print').addEventListener('click', () => window.print());
document.getElementById('btn-close-receipt').addEventListener('click', () => {
    document.getElementById('receipt-modal').classList.add('hidden');
});

/* Live clock */
function updateClock() {
    const now = new Date();
    const clock = document.getElementById('header-clock');
    const date  = document.getElementById('header-date');
    if (clock) clock.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    if (date)  date.textContent  = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
}
updateClock();
setInterval(updateClock, 1000);

/* Typewriter */
(function () {
    const phrases = ['AR Coffee Shop', 'Panel Kasir', 'AR Coffee Shop'];
    let pi = 0, ci = 0, del = false;
    const el = document.getElementById('brand-name');
    if (!el) return;
    function tick() {
        const w = phrases[pi];
        el.textContent = del ? w.slice(0, ci--) : w.slice(0, ci++);
        let d = del ? 45 : 90;
        if (!del && ci > w.length) { d = pi === phrases.length - 1 ? 99999 : 1800; del = true; }
        else if (del && ci < 0)   { ci = 0; del = false; pi = Math.min(pi + 1, phrases.length - 1); d = 400; }
        setTimeout(tick, d);
    }
    setTimeout(tick, 600);
})();

/* Init + Polling setiap 3 detik */
fetchOrders();
setInterval(fetchOrders, 3000);
