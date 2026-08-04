/* Read table from QR code URL param: menu/?table=5 */
const urlParams = new URLSearchParams(window.location.search);
const tableFromUrl = urlParams.get('table') || '';

let customerName = sessionStorage.getItem('ar_customer_name') || '';
let customerTable = tableFromUrl || sessionStorage.getItem('ar_customer_table') || '';

const PRODUCTS = [
    { id: 1, name: 'Kopi Susu Gula Aren', price: 18000, category: 'Minuman',
      image: 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=300&fit=crop&auto=format' },
    { id: 2, name: 'Americano', price: 15000, category: 'Minuman',
      image: 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=300&fit=crop&auto=format' },
    { id: 3, name: 'Cappuccino', price: 22000, category: 'Minuman',
      image: 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=300&fit=crop&auto=format' },
    { id: 4, name: 'Matcha Latte', price: 25000, category: 'Minuman',
      image: 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&h=300&fit=crop&auto=format' },
    { id: 5, name: 'Croissant', price: 15000, category: 'Makanan',
      image: 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&h=300&fit=crop&auto=format' },
    { id: 6, name: 'Roti Bakar', price: 12000, category: 'Makanan',
      image: 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400&h=300&fit=crop&auto=format' }
];

let order = [];
let currentFilter = 'all';
let currentSearch = '';
let pendingOrderData = null;

const channel = new BroadcastChannel('ar_coffee_orders');

function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

/* Welcome modal */
function showWelcomeModal() {
    const modal = document.getElementById('welcome-modal');
    if (modal) modal.classList.remove('hidden');
    const inp = document.getElementById('welcome-name-input');
    if (inp) {
        inp.focus();
        inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') submitWelcome(); });
    }
    if (tableFromUrl) {
        const tableDisplay = document.getElementById('welcome-table-display');
        if (tableDisplay) tableDisplay.textContent = 'Meja ' + tableFromUrl;
    }
}

function submitWelcome() {
    const inp = document.getElementById('welcome-name-input');
    const name = inp ? inp.value.trim() : '';
    if (!name) {
        inp && inp.classList.add('border-red-400');
        return;
    }
    customerName = name;
    sessionStorage.setItem('ar_customer_name', customerName);
    if (tableFromUrl) {
        customerTable = tableFromUrl;
        sessionStorage.setItem('ar_customer_table', customerTable);
    }
    document.getElementById('welcome-modal').classList.add('hidden');
    fillFormFields();
    updateTableBadge();
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('btn-welcome-enter').addEventListener('click', submitWelcome);

    if (!customerName) {
        showWelcomeModal();
    } else {
        fillFormFields();
        updateTableBadge();
    }
});

function fillFormFields() {
    const nameEl  = document.getElementById('customer-name');
    const tableEl = document.getElementById('table-number');
    if (nameEl)  nameEl.value  = customerName;
    if (tableEl) tableEl.value = customerTable;
}

function updateTableBadge() {
    const badge = document.getElementById('table-badge');
    if (badge && customerTable) badge.textContent = 'Meja ' + customerTable;
}

/* Reset customer session (on logout / change table) */
function resetSession() {
    sessionStorage.removeItem('ar_customer_name');
    sessionStorage.removeItem('ar_customer_table');
    window.location.reload();
}
document.getElementById('btn-logout').addEventListener('click', resetSession);

/* Lightbox */
function openLightbox(src, name, price) {
    const lb = document.getElementById('lightbox');
    const box = document.getElementById('lightbox-box');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-name').textContent = name;
    document.getElementById('lightbox-price').textContent = price;
    box.classList.remove('closing');
    lb.classList.remove('hidden');
}

function closeLightbox() {
    const box = document.getElementById('lightbox-box');
    box.classList.add('closing');
    setTimeout(function () { document.getElementById('lightbox').classList.add('hidden'); }, 180);
}

function showToast(message, type) {
    type = type || 'success';
    const container = document.getElementById('toast-container');
    const icons = { success: '✓', error: '✕', warning: '⚠️' };
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<span>' + (icons[type] || '•') + '</span><span>' + message + '</span>';
    container.appendChild(toast);
    setTimeout(function () {
        toast.style.animation = 'toastFadeOut 0.3s ease-in forwards';
        setTimeout(function () { toast.remove(); }, 300);
    }, 3000);
}

function renderMenu() {
    const grid = document.getElementById('menu-grid');
    grid.innerHTML = '';
    const filtered = PRODUCTS.filter(function (p) {
        return (currentFilter === 'all' || p.category === currentFilter) &&
               p.name.toLowerCase().includes(currentSearch.toLowerCase());
    });

    if (filtered.length === 0) {
        grid.innerHTML = '<div class="col-span-full text-center py-16 px-4"><div class="text-5xl mb-3 opacity-30">&#x1F50D;</div><p class="text-stone-400 font-medium">Menu tidak ditemukan</p></div>';
        return;
    }

    filtered.forEach(function (p, index) {
        const inOrder = order.find(function (i) { return i.id === p.id; });
        const card = document.createElement('div');
        card.className = 'menu-card bg-white rounded-xl shadow-md overflow-hidden flex flex-col hover:shadow-xl transition-shadow group';
        card.style.animationDelay = (index * 0.05) + 's';
        card.innerHTML =
            '<div class="relative h-36 overflow-hidden bg-stone-100 cursor-zoom-in" onclick="openLightbox(\'' + p.image + '\',\'' + p.name + '\',\'' + formatRupiah(p.price) + '\')">' +
                '<img src="' + p.image + '" alt="' + p.name + '" class="product-image w-full h-full object-cover pointer-events-none">' +
                '<div class="absolute inset-0 bg-gradient-to-t from-black/25 to-transparent pointer-events-none"></div>' +
                '<span class="absolute top-2 right-2 text-xs bg-white/90 text-amber-700 font-bold px-2 py-0.5 rounded-full shadow-sm pointer-events-none">' + p.category + '</span>' +
                (inOrder ? '<span class="absolute top-2 left-2 bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow pointer-events-none">x' + inOrder.qty + '</span>' : '') +
                '<div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity bg-black/20 pointer-events-none">' +
                    '<svg class="w-8 h-8 text-white drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M11 8v6M8 11h6"/></svg>' +
                '</div>' +
            '</div>' +
            '<div class="p-3 flex-1 flex flex-col">' +
                '<h3 class="font-bold text-stone-800 text-sm mb-2 flex-1 leading-snug">' + p.name + '</h3>' +
                '<div class="flex justify-between items-center mt-auto">' +
                    '<span class="font-bold text-amber-700">' + formatRupiah(p.price) + '</span>' +
                    '<button onclick="addToOrder(' + p.id + ')" class="bg-amber-600 text-white w-9 h-9 rounded-full flex items-center justify-center hover:bg-amber-700 active:scale-90 transition text-xl shadow-md hover:shadow-lg">+</button>' +
                '</div>' +
            '</div>';
        grid.appendChild(card);
    });
}

function addToOrder(productId) {
    const product = PRODUCTS.find(function (p) { return p.id === productId; });
    const existing = order.find(function (i) { return i.id === productId; });
    if (existing) { existing.qty++; } else { order.push(Object.assign({}, product, { qty: 1 })); }
    updateOrderUI();
    renderMenu();
}

function changeOrderQty(productId, delta) {
    const item = order.find(function (i) { return i.id === productId; });
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) order = order.filter(function (i) { return i.id !== productId; });
    updateOrderUI();
    renderMenu();
}

function removeFromOrder(productId) {
    order = order.filter(function (i) { return i.id !== productId; });
    updateOrderUI();
    renderMenu();
}

function updateOrderUI() {
    const container = document.getElementById('order-items');
    const badge = document.getElementById('order-item-count');
    const headerBadge = document.getElementById('order-count-badge');
    const totalCount = order.reduce(function (s, i) { return s + i.qty; }, 0);
    headerBadge.textContent = totalCount;

    if (order.length === 0) {
        container.innerHTML = '<div class="text-center py-12 px-4"><div class="text-5xl mb-3 opacity-30">&#x1F6D2;</div><p class="text-stone-400 font-medium">Belum ada pesanan</p><p class="text-stone-300 text-xs mt-1">Tambahkan menu favorit Anda</p></div>';
        document.getElementById('order-total').textContent = 'Rp 0';
        badge.classList.add('hidden');
        return;
    }

    badge.textContent = totalCount;
    badge.classList.remove('hidden');

    let total = 0;
    container.innerHTML = '';
    order.forEach(function (item, index) {
        const subtotal = item.price * item.qty;
        total += subtotal;
        const div = document.createElement('div');
        div.className = 'cart-item flex justify-between items-center bg-stone-50 p-2 rounded-lg border border-stone-100';
        div.style.animationDelay = (index * 0.03) + 's';
        div.innerHTML =
            '<div class="flex-1 min-w-0 mr-2">' +
                '<div class="font-semibold text-sm text-stone-800 truncate">' + item.name + '</div>' +
                '<div class="text-xs text-stone-500">' + formatRupiah(item.price) + ' &times; ' + item.qty + ' = <span class="font-medium text-amber-700">' + formatRupiah(subtotal) + '</span></div>' +
            '</div>' +
            '<div class="flex items-center gap-1 shrink-0">' +
                '<button onclick="changeOrderQty(' + item.id + ', -1)" class="w-6 h-6 rounded-md bg-stone-200 hover:bg-stone-300 flex items-center justify-center text-stone-700 font-bold text-sm">-</button>' +
                '<span class="text-sm font-bold w-6 text-center">' + item.qty + '</span>' +
                '<button onclick="changeOrderQty(' + item.id + ', 1)" class="w-6 h-6 rounded-md bg-stone-200 hover:bg-stone-300 flex items-center justify-center text-stone-700 font-bold text-sm">+</button>' +
                '<button onclick="removeFromOrder(' + item.id + ')" class="ml-1 w-6 h-6 rounded-md text-red-400 hover:bg-red-50 hover:text-red-600 flex items-center justify-center text-lg leading-none">&times;</button>' +
            '</div>';
        container.appendChild(div);
    });
    document.getElementById('order-total').textContent = formatRupiah(total);
}

function submitOrder() {
    if (order.length === 0) return showToast('Pilih menu terlebih dahulu!', 'warning');
    const nameVal  = document.getElementById('customer-name').value.trim();
    const tableVal = document.getElementById('table-number').value.trim();
    if (!nameVal)  return showToast('Masukkan nama Anda', 'warning');
    if (!tableVal) return showToast('Masukkan nomor meja', 'warning');

    customerName  = nameVal;
    customerTable = tableVal;
    sessionStorage.setItem('ar_customer_name',  customerName);
    sessionStorage.setItem('ar_customer_table', customerTable);

    const total   = order.reduce(function (s, i) { return s + i.price * i.qty; }, 0);
    const orderId = 'ORD-' + Date.now().toString().slice(-8);

    pendingOrderData = {
        id: orderId,
        customerName: customerName,
        tableNumber: customerTable,
        items: order.map(function (i) { return Object.assign({}, i); }),
        total: total,
        status: 'paid',
        createdAt: new Date().toISOString()
    };

    showPaymentModal(pendingOrderData);
}

function showPaymentModal(ord) {
    document.getElementById('pay-order-id').textContent  = ord.id;
    document.getElementById('pay-customer').textContent  = ord.customerName;
    document.getElementById('pay-table').textContent     = 'Meja ' + ord.tableNumber;
    document.getElementById('pay-total').textContent     = formatRupiah(ord.total);
    document.getElementById('pay-items').innerHTML = ord.items.map(function (i) {
        return '<div class="flex justify-between"><span class="text-stone-600">' + i.name + ' x' + i.qty + '</span><span class="font-semibold text-stone-800">' + formatRupiah(i.price * i.qty) + '</span></div>';
    }).join('');
    document.getElementById('payment-modal').classList.remove('hidden');
}

function onPaymentSuccess() {
    const ord = pendingOrderData;
    if (!ord) return;

    const pending = JSON.parse(localStorage.getItem('ar_pending_orders') || '[]');
    pending.unshift(ord);
    localStorage.setItem('ar_pending_orders', JSON.stringify(pending));

    const txs = JSON.parse(localStorage.getItem('wk_transactions') || '[]');
    txs.unshift({
        id: ord.id,
        customer_name: ord.customerName,
        table_number: ord.tableNumber,
        total: ord.total,
        status: 'Paid',
        date: ord.createdAt,
        items: JSON.stringify(ord.items)
    });
    localStorage.setItem('wk_transactions', JSON.stringify(txs));

    channel.postMessage({ type: 'ORDER_PAID', order: ord });

    document.getElementById('receipt-order-id').textContent  = ord.id;
    document.getElementById('receipt-customer').textContent  = ord.customerName;
    document.getElementById('receipt-table').textContent     = 'Meja ' + ord.tableNumber;
    document.getElementById('receipt-total').textContent     = formatRupiah(ord.total);
    document.getElementById('receipt-date').textContent      = new Date(ord.createdAt).toLocaleString('id-ID');
    document.getElementById('receipt-items').innerHTML = ord.items.map(function (i) {
        return '<div class="flex justify-between"><span class="text-stone-600">' + i.name + ' x' + i.qty + '</span><span class="font-medium text-stone-800">' + formatRupiah(i.price * i.qty) + '</span></div>';
    }).join('');

    document.getElementById('payment-modal').classList.add('hidden');
    document.getElementById('order-success-modal').classList.remove('hidden');

    order = [];
    pendingOrderData = null;
    updateOrderUI();
    renderMenu();
}

/* Events */
document.getElementById('btn-submit-order').addEventListener('click', submitOrder);
document.getElementById('btn-confirm-pay').addEventListener('click', onPaymentSuccess);
document.getElementById('btn-cancel-pay').addEventListener('click', function () {
    document.getElementById('payment-modal').classList.add('hidden');
    pendingOrderData = null;
});
document.getElementById('btn-order-again').addEventListener('click', function () {
    document.getElementById('order-success-modal').classList.add('hidden');
    fillFormFields();
});

document.getElementById('search-input').addEventListener('input', function (e) {
    currentSearch = e.target.value;
    renderMenu();
});
document.getElementById('category-pills').addEventListener('click', function (e) {
    const pill = e.target.closest('.cat-pill');
    if (!pill) return;
    document.querySelectorAll('.cat-pill').forEach(function (p) { p.classList.remove('active'); });
    pill.classList.add('active');
    currentFilter = pill.dataset.cat;
    renderMenu();
});

document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
document.getElementById('lightbox').addEventListener('click', function (e) { if (e.target === e.currentTarget) closeLightbox(); });
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLightbox(); });

function updateClock() {
    const now   = new Date();
    const clock = document.getElementById('header-clock');
    const date  = document.getElementById('header-date');
    if (clock) clock.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    if (date)  date.textContent  = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
}
updateClock();
setInterval(updateClock, 1000);

renderMenu();
