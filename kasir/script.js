/* Auth guard */
const auth = JSON.parse(sessionStorage.getItem('ar_auth') || 'null');
if (!auth || auth.role !== 'kasir') {
    window.location.replace('../login.html');
}

const headerUsername = document.getElementById('header-username');
if (headerUsername && auth) headerUsername.textContent = auth.name;

function logout() {
    sessionStorage.removeItem('ar_auth');
    window.location.replace('../login.html');
}
document.getElementById('btn-logout').addEventListener('click', logout);

/* State */
let transactions = [];
let pendingOrders = JSON.parse(localStorage.getItem('ar_pending_orders') || '[]');

/* BroadcastChannel - terima pesanan lunas dari customer.html */
const orderChannel = new BroadcastChannel('ar_coffee_orders');
orderChannel.onmessage = (e) => {
    if (e.data.type === 'ORDER_PAID') {
        pendingOrders.unshift(e.data.order);
        updatePesananBadge();
        renderPendingOrders();
        updateStats();
        showToast('Pesanan baru: ' + e.data.order.customerName + ' — Meja ' + e.data.order.tableNumber, 'success');
    }
};

window.addEventListener('storage', (e) => {
    if (e.key === 'ar_pending_orders') {
        pendingOrders = JSON.parse(e.newValue || '[]');
        updatePesananBadge();
        updateStats();
        renderPendingOrders();
    }
});

/* Helpers */
function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

function showToast(message, type) {
    type = type || 'success';
    const container = document.getElementById('toast-container');
    const icons = { success: '✓', error: '✕', warning: '⚠️' };
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<span>' + (icons[type] || '•') + '</span><span>' + message + '</span>';
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'toastFadeOut 0.3s ease-in forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/* Pesanan Masuk */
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
            '<p class="text-stone-300 text-sm mt-1">Pesanan dari pelanggan akan muncul di sini secara otomatis</p></div>';
        return;
    }

    const statusConfig = {
        paid:       { label: 'Lunas — Belum Diproses', pill: 'bg-amber-100 text-amber-700 border border-amber-200', dot: 'bg-amber-500',               border: 'border-amber-500' },
        processing: { label: 'Sedang Disiapkan',             pill: 'bg-blue-100 text-blue-700 border border-blue-200',    dot: 'bg-blue-500 animate-pulse', border: 'border-blue-500' },
        done:       { label: 'Selesai',                       pill: 'bg-green-100 text-green-700 border border-green-200', dot: 'bg-green-500',               border: 'border-green-500' }
    };

    list.innerHTML = '';
    const sorted = [
        ...pendingOrders.filter(o => o.status !== 'done'),
        ...pendingOrders.filter(o => o.status === 'done')
    ];

    sorted.forEach(ord => {
        const s = statusConfig[ord.status] || statusConfig.paid;
        const timeAgo = getTimeAgo(new Date(ord.createdAt));
        const itemsList = ord.items.map(i =>
            '<span class="inline-flex items-center gap-1 bg-white border border-stone-200 px-2 py-0.5 rounded-full text-xs">' +
            '<span class="font-bold text-stone-800">' + i.name + '</span>' +
            '<span class="text-stone-400">x' + i.qty + '</span></span>'
        ).join('');

        const iconPrint = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>';
        const iconCheck = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
        const iconBolt  = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';

        let actions = '';
        if (ord.status === 'paid') {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="processOrder(\'' + ord.id + '\')" class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-bold text-sm hover:bg-blue-700 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconBolt + ' Mulai Siapkan</button>' +
                '<button onclick="printOrderReceipt(\'' + ord.id + '\')" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center gap-1.5">' + iconPrint + ' Struk</button>' +
                '</div>';
        } else if (ord.status === 'processing') {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="doneOrder(\'' + ord.id + '\')" class="flex-1 bg-green-600 text-white py-2 rounded-lg font-bold text-sm hover:bg-green-700 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconCheck + ' Tandai Selesai</button>' +
                '<button onclick="printOrderReceipt(\'' + ord.id + '\')" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center gap-1.5">' + iconPrint + ' Struk</button>' +
                '</div>';
        } else {
            actions = '<div class="flex gap-2 mt-3">' +
                '<button onclick="printOrderReceipt(\'' + ord.id + '\')" class="w-full py-2 rounded-lg border border-stone-200 text-stone-500 font-semibold text-sm hover:bg-stone-50 active:scale-95 transition flex items-center justify-center gap-1.5">' + iconPrint + ' Cetak Ulang Struk</button>' +
                '</div>';
        }

        const card = document.createElement('div');
        card.className = 'bg-white rounded-xl shadow-sm p-4 border-l-4 ' + s.border + ' mb-3';
        card.innerHTML =
            '<div class="flex justify-between items-start">' +
                '<div class="min-w-0 flex-1">' +
                    '<div class="flex items-center gap-2 flex-wrap mb-1">' +
                        '<span class="font-mono text-xs text-stone-400">' + ord.id + '</span>' +
                        '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold ' + s.pill + '">' +
                            '<span class="w-1.5 h-1.5 rounded-full ' + s.dot + ' inline-block"></span>' + s.label +
                        '</span>' +
                    '</div>' +
                    '<div class="font-black text-stone-800 text-lg leading-tight">' + ord.customerName + '</div>' +
                    '<div class="text-stone-500 text-sm">Meja ' + ord.tableNumber + '</div>' +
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

function processOrder(orderId) {
    updateOrderStatus(orderId, 'processing');
    showToast('Pesanan sedang disiapkan', 'success');
}

function doneOrder(orderId) {
    updateOrderStatus(orderId, 'done');
    showToast('Pesanan selesai!', 'success');
}

function printOrderReceipt(orderId) {
    const ord = pendingOrders.find(o => o.id === orderId);
    if (ord) showReceipt(ord.id, ord.customerName, ord.tableNumber, ord.total, ord.items);
}

function updateOrderStatus(orderId, status) {
    pendingOrders = pendingOrders.map(o => o.id === orderId ? Object.assign({}, o, { status: status }) : o);
    localStorage.setItem('ar_pending_orders', JSON.stringify(pendingOrders));
    updatePesananBadge();
    updateStats();
    renderPendingOrders();
}

/* Struk */
function showReceipt(orderId, customerName, tableNumber, total, items) {
    const content = document.getElementById('receipt-content');
    const itemsHtml = items.map(i =>
        '<div class="flex justify-between"><span>' + i.name + ' x' + i.qty + '</span><span>' + formatRupiah(i.price * i.qty) + '</span></div>'
    ).join('');

    content.innerHTML =
        '<div class="flex justify-between text-xs text-stone-500 mb-2"><span class="font-mono">' + orderId + '</span><span>' + new Date().toLocaleString('id-ID') + '</span></div>' +
        '<div class="text-xs text-stone-600 mb-1">Pelanggan: <strong>' + customerName + '</strong></div>' +
        '<div class="text-xs text-stone-600 mb-3">Meja: <strong>' + tableNumber + '</strong></div>' +
        '<div class="receipt-divider"></div>' +
        itemsHtml +
        '<div class="receipt-divider"></div>' +
        '<div class="flex justify-between font-bold text-base"><span>TOTAL</span><span>' + formatRupiah(total) + '</span></div>' +
        '<div class="text-center mt-3 text-xs text-green-600 font-bold bg-green-50 py-1 rounded">&#x2713; LUNAS</div>';

    document.getElementById('receipt-modal').classList.remove('hidden');
}

/* Riwayat */
function loadTransactions() {
    const txs = JSON.parse(localStorage.getItem('wk_transactions') || '[]');
    const tbody = document.getElementById('transaction-table-body');
    tbody.innerHTML = '';
    if (txs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-stone-400">Belum ada transaksi</td></tr>';
        return;
    }
    txs.forEach(t => {
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-amber-50 transition';
        const sc = t.status === 'Paid' ? 'status-paid' : t.status === 'Failed' ? 'status-failed' : 'status-pending';
        tr.innerHTML =
            '<td class="p-3 font-mono text-xs text-stone-500">' + t.id + '</td>' +
            '<td class="p-3 font-medium">' + t.customer_name + '</td>' +
            '<td class="p-3">' + t.table_number + '</td>' +
            '<td class="p-3 font-bold text-amber-700">' + formatRupiah(t.total) + '</td>' +
            '<td class="p-3"><span class="px-2 py-1 rounded-full text-xs font-bold ' + sc + '">' + t.status + '</span></td>' +
            '<td class="p-3 text-xs text-stone-500">' + new Date(t.date).toLocaleString('id-ID') + '</td>';
        tbody.appendChild(tr);
    });
}

/* Tab switching */
const TAB_AP = 'tab-btn relative flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 text-white font-semibold text-sm transition-all hover:bg-amber-500 shadow-md shadow-amber-900/40';
const TAB_IP = 'tab-btn relative flex items-center gap-2 px-4 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white';
const TAB_A  = 'tab-btn flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-600 text-white font-semibold text-sm transition-all hover:bg-amber-500 shadow-md shadow-amber-900/40';
const TAB_I  = 'tab-btn flex items-center gap-2 px-4 py-2 rounded-lg bg-stone-700 text-stone-300 font-semibold text-sm transition-all hover:bg-stone-600 hover:text-white';

document.getElementById('tab-pesanan').addEventListener('click', () => {
    pendingOrders = JSON.parse(localStorage.getItem('ar_pending_orders') || '[]');
    document.getElementById('view-pesanan').classList.remove('hidden');
    document.getElementById('view-riwayat').classList.add('hidden');
    document.getElementById('tab-pesanan').className = TAB_AP;
    document.getElementById('tab-riwayat').className = TAB_I;
    renderPendingOrders(); updateStats(); updatePesananBadge();
});

document.getElementById('tab-riwayat').addEventListener('click', () => {
    document.getElementById('view-pesanan').classList.add('hidden');
    document.getElementById('view-riwayat').classList.remove('hidden');
    document.getElementById('tab-pesanan').className = TAB_IP;
    document.getElementById('tab-riwayat').className = TAB_A;
    loadTransactions();
});

document.getElementById('btn-clear-orders').addEventListener('click', () => {
    pendingOrders = pendingOrders.filter(o => o.status !== 'done');
    localStorage.setItem('ar_pending_orders', JSON.stringify(pendingOrders));
    renderPendingOrders(); updateStats();
    showToast('Pesanan selesai dibersihkan', 'success');
});

document.getElementById('btn-reset-history').addEventListener('click', () => {
    if (!confirm('Hapus semua riwayat transaksi? Tindakan ini tidak bisa dibatalkan.')) return;
    localStorage.removeItem('wk_transactions');
    loadTransactions();
    showToast('Riwayat transaksi berhasil dihapus', 'success');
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

/* Init */
renderPendingOrders();
updatePesananBadge();
updateStats();

