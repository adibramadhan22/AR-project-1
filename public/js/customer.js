const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const PRODUCTS = window.MENU_CONFIG.products || [];
let customerName = window.MENU_CONFIG.customerName || '';
let customerTable = window.MENU_CONFIG.customerTable || '';
const tableFromUrl = window.MENU_CONFIG.tableFromUrl || '';

let order = [];
let currentFilter = 'all';
let currentSearch = '';
let pendingOrderData = null;
let isSubmittingPayment = false;

const channel = new BroadcastChannel('ar_coffee_orders');

function formatRupiah(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
}

/* Welcome / Guest Setup Modal */
function showWelcomeModal() {
    const modal = document.getElementById('welcome-modal');
    const inpName = document.getElementById('welcome-name-input');
    const inpTable = document.getElementById('welcome-table-input');
    if (inpName) inpName.value = customerName;
    if (inpTable) inpTable.value = customerTable || tableFromUrl;
    if (modal) modal.classList.remove('hidden');
    if (inpName) setTimeout(() => inpName.focus(), 50);
}

function hideWelcomeModal() {
    const modal = document.getElementById('welcome-modal');
    if (modal) modal.classList.add('hidden');
}

async function submitWelcome() {
    const inpName = document.getElementById('welcome-name-input');
    const inpTable = document.getElementById('welcome-table-input');
    const nameVal = inpName ? inpName.value.trim() : '';
    const tableVal = inpTable ? inpTable.value.trim() : '';

    if (!nameVal) {
        if (inpName) inpName.focus();
        showToast('Silakan masukkan nama Anda', 'warning');
        return;
    }

    customerName = nameVal;
    if (tableVal) customerTable = tableVal;

    fillFormFields();
    updateTableBadge();
    hideWelcomeModal();

    try {
        await fetch(window.MENU_CONFIG.routes.saveSession, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                customer_name: customerName,
                table_number: customerTable
            })
        });
    } catch (e) {
        // Session tetap tersimpan di form
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const btnWelcome = document.getElementById('btn-welcome-enter');
    const btnCloseWelcome = document.getElementById('btn-close-welcome');
    const btnEditGuest = document.getElementById('btn-edit-guest');
    const inpWelcomeName = document.getElementById('welcome-name-input');
    const inpWelcomeTable = document.getElementById('welcome-table-input');

    if (btnWelcome) btnWelcome.addEventListener('click', submitWelcome);
    if (btnCloseWelcome) btnCloseWelcome.addEventListener('click', hideWelcomeModal);
    if (btnEditGuest) btnEditGuest.addEventListener('click', showWelcomeModal);
    if (inpWelcomeName) inpWelcomeName.addEventListener('keydown', e => { if (e.key === 'Enter') submitWelcome(); });
    if (inpWelcomeTable) inpWelcomeTable.addEventListener('keydown', e => { if (e.key === 'Enter') submitWelcome(); });

    fillFormFields();
    updateTableBadge();
});

function fillFormFields() {
    const nameEl  = document.getElementById('customer-name');
    const tableEl = document.getElementById('table-number');
    if (nameEl && customerName)  nameEl.value  = customerName;
    if (tableEl && customerTable) tableEl.value = customerTable;
}

function updateTableBadge() {
    const pill = document.getElementById('header-customer-pill');
    const badge = document.getElementById('table-badge');
    if (!badge || !pill) return;

    const parts = [];
    if (customerTable) parts.push('Meja ' + customerTable);
    if (customerName) parts.push(customerName);

    if (parts.length > 0) {
        badge.textContent = parts.join(' • ');
        pill.classList.remove('hidden');
        pill.classList.add('flex');
    } else {
        pill.classList.add('hidden');
        pill.classList.remove('flex');
    }
}

document.getElementById('customer-name').addEventListener('input', (e) => {
    customerName = e.target.value.trim();
    updateTableBadge();
});
document.getElementById('table-number').addEventListener('input', (e) => {
    customerTable = e.target.value.trim();
    updateTableBadge();
});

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
    toast.innerHTML = '<span>' + (icons[type] || '•') + '</span><span>' + escapeHtml(message) + '</span>';
    container.appendChild(toast);
    setTimeout(function () {
        toast.style.animation = 'toastFadeOut 0.3s ease-in forwards';
        setTimeout(function () { toast.remove(); }, 300);
    }, 3000);
}

/* Render Menu Grid */
function renderMenu() {
    const grid = document.getElementById('menu-grid');
    grid.innerHTML = '';
    const filtered = PRODUCTS.filter(function (p) {
        return (currentFilter === 'all' || p.category === currentFilter) &&
               p.name.toLowerCase().includes(currentSearch.toLowerCase());
    });

    if (filtered.length === 0) {
        grid.innerHTML =
            '<div class="col-span-full bg-white rounded-2xl border border-stone-200/80 text-center py-14 px-4">' +
                '<p class="text-stone-500 font-semibold text-sm">Menu tidak ditemukan</p>' +
                '<p class="text-stone-400 text-xs mt-1">Coba kata kunci atau kategori lainnya</p>' +
            '</div>';
        return;
    }

    filtered.forEach(function (p) {
        const inOrder = order.find(function (i) { return i.id === p.id; });
        const card = document.createElement('div');
        card.className = 'bg-white rounded-2xl border ' + (inOrder ? 'border-amber-400 ring-2 ring-amber-500/15' : 'border-stone-200/80') + ' overflow-hidden flex flex-col shadow-2xs hover:shadow-md transition group';

        const imgBox = document.createElement('div');
        imgBox.className = 'relative h-44 overflow-hidden bg-stone-100 cursor-zoom-in';
        imgBox.addEventListener('click', function () {
            openLightbox(p.image || '', p.name, formatRupiah(p.price));
        });
        imgBox.innerHTML =
            '<img src="' + escapeHtml(p.image || '') + '" alt="' + escapeHtml(p.name) + '" class="product-image w-full h-full object-cover pointer-events-none">' +
            '<span class="absolute top-3 right-3 text-[11px] bg-white/95 text-stone-700 font-bold px-2.5 py-0.5 rounded-full shadow-xs pointer-events-none">' + escapeHtml(p.category) + '</span>' +
            (inOrder ? '<span class="absolute top-3 left-3 bg-amber-600 text-white text-[11px] font-extrabold px-2.5 py-0.5 rounded-full shadow pointer-events-none">' + inOrder.qty + ' dipilih</span>' : '');

        const bodyBox = document.createElement('div');
        bodyBox.className = 'p-4 flex-1 flex flex-col';

        const actionHtml = inOrder
            ? '<div class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 rounded-full p-1">' +
                '<button type="button" onclick="changeOrderQty(' + p.id + ', -1)" class="w-7 h-7 rounded-full bg-white hover:bg-stone-100 text-stone-700 font-bold text-sm flex items-center justify-center shadow-2xs transition">-</button>' +
                '<span class="w-6 text-center font-extrabold text-xs text-amber-800 tabular-nums">' + inOrder.qty + '</span>' +
                '<button type="button" onclick="changeOrderQty(' + p.id + ', 1)" class="w-7 h-7 rounded-full bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm flex items-center justify-center shadow-2xs transition">+</button>' +
              '</div>'
            : '<button type="button" onclick="addToOrder(' + p.id + ')" class="px-3.5 py-1.5 rounded-full bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs shadow-2xs transition active:scale-95">+ Tambah</button>';

        bodyBox.innerHTML =
            '<h3 class="font-bold text-stone-900 text-[15px] leading-snug">' + escapeHtml(p.name) + '</h3>' +
            '<p class="text-xs text-stone-400 mt-1 mb-4 line-clamp-2 flex-1">' + escapeHtml(p.description || 'Disiapkan segar oleh barista AR Coffee Shop.') + '</p>' +
            '<div class="flex justify-between items-center pt-2 border-t border-stone-100">' +
                '<span class="font-extrabold text-amber-600 text-sm tabular-nums">' + formatRupiah(p.price) + '</span>' +
                actionHtml +
            '</div>';

        card.appendChild(imgBox);
        card.appendChild(bodyBox);
        grid.appendChild(card);
    });
}

function addToOrder(productId) {
    const product = PRODUCTS.find(function (p) { return p.id === productId; });
    if (!product) return;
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
    const mobileBar = document.getElementById('mobile-cart-bar');
    const mobileCount = document.getElementById('mobile-cart-count');
    const mobileTotal = document.getElementById('mobile-cart-total');

    const totalCount = order.reduce(function (s, i) { return s + i.qty; }, 0);
    headerBadge.textContent = totalCount;

    if (order.length === 0) {
        container.innerHTML =
            '<div class="text-center py-10 px-4">' +
                '<div class="w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3">' +
                    '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>' +
                '</div>' +
                '<p class="text-stone-500 font-semibold text-sm">Keranjang masih kosong</p>' +
                '<p class="text-stone-400 text-xs mt-0.5">Klik tombol <strong>+ Tambah</strong> pada menu di samping</p>' +
            '</div>';
        document.getElementById('order-total').textContent = 'Rp 0';
        badge.classList.add('hidden');
        if (mobileBar) mobileBar.classList.add('hidden');
        return;
    }

    badge.textContent = totalCount + ' item';
    badge.classList.remove('hidden');

    let total = 0;
    container.innerHTML = '';
    order.forEach(function (item) {
        const subtotal = item.price * item.qty;
        total += subtotal;
        const div = document.createElement('div');
        div.className = 'flex items-center gap-3 bg-stone-50/90 p-2.5 rounded-xl border border-stone-200/70';
        div.innerHTML =
            '<img src="' + escapeHtml(item.image || '') + '" alt="" class="w-11 h-11 rounded-lg object-cover bg-stone-200 shrink-0">' +
            '<div class="flex-1 min-w-0">' +
                '<div class="font-bold text-xs text-stone-900 truncate">' + escapeHtml(item.name) + '</div>' +
                '<div class="text-[11px] font-semibold text-amber-600 mt-0.5 tabular-nums">' + formatRupiah(subtotal) + '</div>' +
            '</div>' +
            '<div class="flex items-center gap-1 shrink-0">' +
                '<button type="button" onclick="changeOrderQty(' + item.id + ', -1)" class="w-6 h-6 rounded-md bg-white border border-stone-200 hover:bg-stone-100 flex items-center justify-center text-stone-700 font-bold text-xs">-</button>' +
                '<span class="text-xs font-extrabold w-5 text-center tabular-nums">' + item.qty + '</span>' +
                '<button type="button" onclick="changeOrderQty(' + item.id + ', 1)" class="w-6 h-6 rounded-md bg-white border border-stone-200 hover:bg-stone-100 flex items-center justify-center text-stone-700 font-bold text-xs">+</button>' +
                '<button type="button" onclick="removeFromOrder(' + item.id + ')" class="ml-0.5 w-6 h-6 rounded-md text-stone-400 hover:bg-red-50 hover:text-red-500 flex items-center justify-center text-base leading-none">&times;</button>' +
            '</div>';
        container.appendChild(div);
    });

    document.getElementById('order-total').textContent = formatRupiah(total);
    if (mobileBar && mobileCount && mobileTotal) {
        mobileCount.textContent = totalCount;
        mobileTotal.textContent = formatRupiah(total);
        mobileBar.classList.remove('hidden');
    }
}

function submitOrder() {
    if (order.length === 0) return showToast('Pilih menu terlebih dahulu!', 'warning');
    const nameEl   = document.getElementById('customer-name');
    const tableEl  = document.getElementById('table-number');
    const nameVal  = nameEl.value.trim();
    const tableVal = tableEl.value.trim();

    if (!nameVal) {
        nameEl.focus();
        return showToast('Masukkan nama pemesan terlebih dahulu', 'warning');
    }
    if (!tableVal) {
        tableEl.focus();
        return showToast('Masukkan nomor meja terlebih dahulu', 'warning');
    }

    customerName  = nameVal;
    customerTable = tableVal;
    updateTableBadge();

    const total = order.reduce(function (s, i) { return s + i.price * i.qty; }, 0);

    pendingOrderData = {
        customerName: customerName,
        tableNumber: customerTable,
        items: order.map(function (i) { return Object.assign({}, i); }),
        total: total
    };

    showPaymentModal(pendingOrderData);
}

function showPaymentModal(ord) {
    document.getElementById('pay-customer').textContent = ord.customerName;
    document.getElementById('pay-table').textContent    = 'Meja ' + ord.tableNumber;
    document.getElementById('pay-total').textContent    = formatRupiah(ord.total);
    document.getElementById('pay-items').innerHTML = ord.items.map(function (i) {
        return '<div class="flex justify-between"><span class="text-stone-600">' + escapeHtml(i.name) + ' &times; ' + i.qty + '</span><span class="font-bold text-stone-800 tabular-nums">' + formatRupiah(i.price * i.qty) + '</span></div>';
    }).join('');
    document.getElementById('payment-modal').classList.remove('hidden');
}

async function onPaymentSuccess() {
    const ord = pendingOrderData;
    if (!ord || isSubmittingPayment) return;

    const btn = document.getElementById('btn-confirm-pay');
    isSubmittingPayment = true;
    btn.disabled = true;
    btn.classList.add('opacity-70');

    try {
        const response = await fetch(window.MENU_CONFIG.routes.storeOrder, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                customer_name: ord.customerName,
                table_number: ord.tableNumber,
                items: ord.items.map(function (i) {
                    return { id: i.id, qty: i.qty };
                })
            })
        });

        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.message || 'Gagal menyimpan pesanan.');
        }

        const savedOrder = data.order;
        channel.postMessage({ type: 'ORDER_PAID', order: savedOrder });

        document.getElementById('receipt-order-id').textContent = savedOrder.id;
        document.getElementById('receipt-customer').textContent = savedOrder.customerName;
        document.getElementById('receipt-table').textContent    = 'Meja ' + savedOrder.tableNumber;
        document.getElementById('receipt-total').textContent    = formatRupiah(savedOrder.total);
        document.getElementById('receipt-date').textContent     = new Date(savedOrder.createdAt).toLocaleString('id-ID');
        document.getElementById('receipt-items').innerHTML = (savedOrder.items || []).map(function (i) {
            return '<div class="flex justify-between"><span class="text-stone-600">' + escapeHtml(i.name) + ' &times; ' + i.qty + '</span><span class="font-semibold text-stone-800 tabular-nums">' + formatRupiah(i.price * i.qty) + '</span></div>';
        }).join('');

        document.getElementById('payment-modal').classList.add('hidden');
        document.getElementById('order-success-modal').classList.remove('hidden');

        if (data.saved_to_db === false) {
            showToast('Mode Simulasi: Nyalakan MySQL XAMPP agar pesanan tersimpan ke database', 'warning');
        }

        order = [];
        pendingOrderData = null;
        updateOrderUI();
        renderMenu();
    } catch (err) {
        showToast(err.message, 'error');
    } finally {
        isSubmittingPayment = false;
        btn.disabled = false;
        btn.classList.remove('opacity-70');
    }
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
    if (clock) clock.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}
updateClock();
setInterval(updateClock, 1000);

renderMenu();
