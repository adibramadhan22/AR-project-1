<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    private function getLandingProducts(): array
    {
        try {
            $products = Product::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->take(6)
                ->get()
                ->map(fn (Product $p) => [
                    'name' => $p->name,
                    'category' => $p->category,
                    'price' => $p->price,
                    'image' => $p->image,
                ])
                ->all();
        } catch (\Throwable $e) {
            $products = [];
        }

        if (empty($products)) {
            $products = [
                ['name' => 'Kopi Susu Gula Aren', 'price' => 18000, 'category' => 'Minuman', 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=300&fit=crop&auto=format'],
                ['name' => 'Americano', 'price' => 15000, 'category' => 'Minuman', 'image' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=300&fit=crop&auto=format'],
                ['name' => 'Cappuccino', 'price' => 22000, 'category' => 'Minuman', 'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=300&fit=crop&auto=format'],
                ['name' => 'Matcha Latte', 'price' => 25000, 'category' => 'Minuman', 'image' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&h=300&fit=crop&auto=format'],
                ['name' => 'Croissant', 'price' => 15000, 'category' => 'Makanan', 'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&h=300&fit=crop&auto=format'],
                ['name' => 'Roti Bakar', 'price' => 12000, 'category' => 'Makanan', 'image' => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400&h=300&fit=crop&auto=format'],
            ];
        }

        return $products;
    }

    public function showCustomerLogin(Request $request): View
    {
        return view('auth.customer', [
            'customerName' => (string) $request->session()->get('ar_customer_name', ''),
            'customerTable' => (string) ($request->query('table') ?? $request->session()->get('ar_customer_table', '')),
        ]);
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('kasir.index');
        }

        return view('home', [
            'products' => $this->getLandingProducts(),
            'openAuthModal' => true,
            'initialAuthMode' => session('auth_mode', 'login'),
        ]);
    }

    public function showKasirLogin(): View|RedirectResponse
    {
        return $this->showLogin();
    }

    public function loginKasir(Request $request)
    {
        $loginInput = trim((string) ($request->input('login') ?? $request->input('username') ?? ''));
        $password = (string) $request->input('password', '');

        if ($loginInput === '' || $password === '') {
            return back()
                ->with('auth_mode', 'login')
                ->withErrors(['kasir_login' => 'Email / ID kasir dan password wajib diisi.'])
                ->withInput(['login' => $loginInput]);
        }

        try {
            $authenticated = Auth::attempt(['username' => $loginInput, 'password' => $password])
                || Auth::attempt(['email' => $loginInput, 'password' => $password]);
        } catch (\Throwable $e) {
            $msg = str_contains($e->getMessage(), '2002')
                ? 'MySQL XAMPP belum aktif. Silakan klik Start pada MySQL di XAMPP Control Panel.'
                : 'Database MySQL belum siap / belum di-migrate. Buka halaman Menu untuk inisialisasi otomatis atau jalankan php artisan migrate --seed.';

            return back()
                ->with('auth_mode', 'login')
                ->withErrors(['kasir_login' => $msg])
                ->withInput(['login' => $loginInput]);
        }

        if ($authenticated) {
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Login berhasil',
                    'redirect' => route('kasir.index'),
                ]);
            }

            return redirect()->intended(route('kasir.index'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Email / ID kasir atau kata sandi salah.',
            ], 422);
        }

        return back()
            ->with('auth_mode', 'login')
            ->withErrors(['kasir_login' => 'Email / ID kasir atau kata sandi salah.'])
            ->withInput(['login' => $loginInput]);
    }

    public function registerKasir(Request $request)
    {
        try {
            $validator = validator($request->all(), [
                'name' => ['required', 'string', 'max:80'],
                'username' => ['required', 'string', 'max:40', 'alpha_dash', 'unique:users,username'],
                'email' => ['required', 'email', 'max:120', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6'],
            ], [
                'username.unique' => 'ID Kasir sudah digunakan.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.min' => 'Password minimal 6 karakter.',
            ]);

            if ($validator->fails()) {
                return back()
                    ->with('auth_mode', 'register')
                    ->withErrors($validator)
                    ->withInput($request->except('password'));
            }

            $validated = $validator->validated();

            $user = User::create([
                'name' => trim($validated['name']),
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
                'role' => 'kasir',
                'password' => Hash::make($validated['password']),
            ]);
        } catch (\Throwable $e) {
            return back()
                ->with('auth_mode', 'register')
                ->withErrors(['register_error' => 'MySQL XAMPP belum aktif atau database belum di-migrate. Nyalakan MySQL di XAMPP terlebih dahulu.'])
                ->withInput($request->except('password'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('kasir.index');
    }

    public function loginCustomer(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:60'],
            'table_number' => ['required', 'string', 'max:20'],
        ], [
            'customer_name.required' => 'Nama dan nomor meja wajib diisi.',
            'table_number.required' => 'Nama dan nomor meja wajib diisi.',
        ]);

        $name = trim($validated['customer_name']);
        $table = trim($validated['table_number']);

        $request->session()->put('ar_customer_name', $name);
        $request->session()->put('ar_customer_table', $table);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berhasil masuk',
                'redirect' => route('menu.index', ['table' => $table]),
            ]);
        }

        return redirect()->route('menu.index', ['table' => $table]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function resetCustomer(Request $request): RedirectResponse
    {
        $table = $request->query('table');
        $request->session()->forget(['ar_customer_name', 'ar_customer_table']);

        if ($table) {
            return redirect()->route('menu.index', ['table' => $table]);
        }

        return redirect()->route('menu.index');
    }
}
