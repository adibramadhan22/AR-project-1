// Redirect if already logged in
const existing = JSON.parse(sessionStorage.getItem('ar_auth') || 'null');
if (existing) {
    window.location.replace(existing.role === 'kasir' ? 'kasir/' : 'menu/');
}

const KASIR_ACCOUNTS = [
    { username: 'admin',  password: 'kasir123', name: 'Admin' },
    { username: 'kasir1', password: 'kopi123',  name: 'Budi' }
];

// ── Tab switching ──────────────────────────────────────────────────────────

const tabKasirBtn    = document.getElementById('tab-kasir-btn');
const tabCustBtn     = document.getElementById('tab-customer-btn');
const formKasir      = document.getElementById('form-kasir');
const formCustomer   = document.getElementById('form-customer');
const indKasir       = document.getElementById('indicator-kasir');
const indCust        = document.getElementById('indicator-customer');

function showTab(tab) {
    const isKasir = tab === 'kasir';
    tabKasirBtn.className  = `flex-1 py-4 text-sm font-bold relative transition-colors ${isKasir ? 'text-amber-600' : 'text-stone-400'}`;
    tabCustBtn.className   = `flex-1 py-4 text-sm font-bold relative transition-colors ${!isKasir ? 'text-amber-600' : 'text-stone-400'}`;
    indKasir.classList.toggle('hidden', !isKasir);
    indCust.classList.toggle('hidden', isKasir);
    formKasir.classList.toggle('hidden', !isKasir);
    formCustomer.classList.toggle('hidden', isKasir);
    // Re-add span content (classes got wiped)
    tabKasirBtn.innerHTML = `<span class="flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>Kasir</span>
        <div id="indicator-kasir" class="absolute bottom-0 left-0 right-0 h-0.5 bg-amber-600 ${isKasir ? '' : 'hidden'}"></div>`;
    tabCustBtn.innerHTML = `<span class="flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>Pelanggan</span>
        <div id="indicator-customer" class="absolute bottom-0 left-0 right-0 h-0.5 bg-amber-600 ${!isKasir ? '' : 'hidden'}"></div>`;
}

tabKasirBtn.addEventListener('click', () => showTab('kasir'));
tabCustBtn.addEventListener('click', () => showTab('customer'));

// ── Show/hide password ─────────────────────────────────────────────────────

document.getElementById('toggle-pwd').addEventListener('click', () => {
    const inp = document.getElementById('kasir-password');
    const icon = document.getElementById('eye-icon');
    const isText = inp.type === 'text';
    inp.type = isText ? 'password' : 'text';
    icon.innerHTML = isText
        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
});

// ── Kasir login ────────────────────────────────────────────────────────────

function kasirLogin() {
    const username = document.getElementById('kasir-username').value.trim();
    const password = document.getElementById('kasir-password').value;
    const errEl    = document.getElementById('kasir-error');

    const match = KASIR_ACCOUNTS.find(a => a.username === username && a.password === password);
    if (!match) {
        errEl.classList.remove('hidden');
        document.getElementById('kasir-password').value = '';
        return;
    }

    errEl.classList.add('hidden');
    sessionStorage.setItem('ar_auth', JSON.stringify({ role: 'kasir', name: match.name }));
    window.location.href = 'kasir/';
}

document.getElementById('btn-kasir-login').addEventListener('click', kasirLogin);
document.getElementById('kasir-password').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') kasirLogin();
});
document.getElementById('kasir-username').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') document.getElementById('kasir-password').focus();
});

// ── Customer login ─────────────────────────────────────────────────────────

function customerLogin() {
    const name     = document.getElementById('customer-name-input').value.trim();
    const table    = document.getElementById('customer-table-input').value.trim();
    const errEl    = document.getElementById('customer-error');

    if (!name || !table) {
        errEl.classList.remove('hidden');
        return;
    }

    errEl.classList.add('hidden');
    sessionStorage.setItem('ar_auth', JSON.stringify({ role: 'customer', name, tableNumber: table }));
    sessionStorage.setItem('ar_customer_name', name);
    sessionStorage.setItem('ar_customer_table', table);
    window.location.href = 'menu/';
}

document.getElementById('btn-customer-login').addEventListener('click', customerLogin);
document.getElementById('customer-table-input').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') customerLogin();
});
document.getElementById('customer-name-input').addEventListener('keydown', (e) => {
    if (e.key === 'Enter') document.getElementById('customer-table-input').focus();
});
