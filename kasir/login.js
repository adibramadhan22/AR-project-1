const KASIR_ACCOUNTS = [
    { username: 'admin',  password: 'kasir123', name: 'Admin' },
    { username: 'kasir1', password: 'kopi123',  name: 'Budi' }
];

/* Redirect if already logged in as kasir */
const existing = JSON.parse(sessionStorage.getItem('ar_auth') || 'null');
if (existing && existing.role === 'kasir') {
    window.location.replace('index.html');
}

/* Show/hide password */
document.getElementById('toggle-pwd').addEventListener('click', function () {
    const inp  = document.getElementById('kasir-password');
    const icon = document.getElementById('eye-icon');
    const isText = inp.type === 'text';
    inp.type = isText ? 'password' : 'text';
    icon.innerHTML = isText
        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
});

/* Login */
function kasirLogin() {
    const username = document.getElementById('kasir-username').value.trim();
    const password = document.getElementById('kasir-password').value;
    const errEl    = document.getElementById('kasir-error');
    const btn      = document.getElementById('btn-login');

    const match = KASIR_ACCOUNTS.find(function (a) { return a.username === username && a.password === password; });
    if (!match) {
        errEl.classList.remove('hidden');
        errEl.style.display = 'flex';
        document.getElementById('kasir-password').value = '';
        return;
    }

    errEl.classList.add('hidden');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memuat...';

    sessionStorage.setItem('ar_auth', JSON.stringify({ role: 'kasir', name: match.name }));
    window.location.href = 'index.html';
}

document.getElementById('btn-login').addEventListener('click', kasirLogin);
document.getElementById('kasir-password').addEventListener('keydown', function (e) { if (e.key === 'Enter') kasirLogin(); });
document.getElementById('kasir-username').addEventListener('keydown', function (e) { if (e.key === 'Enter') document.getElementById('kasir-password').focus(); });

/* Clear any stale non-kasir session (e.g. leftover customer session) */
var stale = JSON.parse(sessionStorage.getItem('ar_auth') || 'null');
if (stale && stale.role !== 'kasir') {
    sessionStorage.removeItem('ar_auth');
}
