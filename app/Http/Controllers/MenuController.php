<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PDO;

class MenuController extends Controller
{
    public static function defaultProducts(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Kopi Susu Gula Aren',
                'price' => 18000,
                'category' => 'Minuman',
                'description' => 'Espresso house blend dengan susu segar dan gula aren asli.',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Americano',
                'price' => 15000,
                'category' => 'Minuman',
                'description' => 'Double shot espresso arabika dengan air hangat/dingin yang segar.',
                'image' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Cappuccino',
                'price' => 22000,
                'category' => 'Minuman',
                'description' => 'Perpaduan seimbang espresso, steamed milk, dan foam lembut.',
                'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Matcha Latte',
                'price' => 25000,
                'category' => 'Minuman',
                'description' => 'Pure ceremonial Uji matcha Jepang berpadu dengan susu creamy.',
                'image' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'id' => 5,
                'name' => 'Butter Croissant',
                'price' => 15000,
                'category' => 'Makanan',
                'description' => 'Pastry renyah berlapis mentega Prancis yang dipanggang hangat.',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
            [
                'id' => 6,
                'name' => 'Roti Bakar Cokelat Keju',
                'price' => 12000,
                'category' => 'Makanan',
                'description' => 'Roti panggang tebal dengan lelehan cokelat dan taburan keju.',
                'image' => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=500&h=380&fit=crop&auto=format',
                'is_active' => true,
            ],
        ];
    }

    /**
     * Ambil produk dari MySQL, atau fallback aman jika MySQL XAMPP belum aktif / belum migrate.
     *
     * @return array{products: array, dbStatus: string, dbMessage: ?string}
     */
    private function loadProductsSafely(): array
    {
        $descriptions = collect(self::defaultProducts())->pluck('description', 'name');

        try {
            $rows = Product::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->get();

            if ($rows->isEmpty()) {
                // Tabel sudah ada tapi belum di-seed -> isi otomatis
                Artisan::call('db:seed', ['--force' => true]);
                $rows = Product::query()->where('is_active', true)->orderBy('id')->get();
            }

            $products = $rows->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category,
                'price' => $p->price,
                'description' => $descriptions->get($p->name, 'Disiapkan segar oleh barista AR Coffee Shop.'),
                'image' => $p->image,
            ])->values()->all();

            return [
                'products' => $products ?: self::defaultProducts(),
                'dbStatus' => 'connected',
                'dbMessage' => null,
            ];
        } catch (\Throwable $e) {
            $msg = $e->getMessage();

            if (str_contains($msg, '2002') || str_contains(strtolower($msg), 'actively refused')) {
                return [
                    'products' => self::defaultProducts(),
                    'dbStatus' => 'mysql_off',
                    'dbMessage' => 'MySQL XAMPP belum dinyalakan. Menu tetap dapat dilihat & dicoba, namun nyalakan MySQL di XAMPP Control Panel agar transaksi tersimpan ke database.',
                ];
            }

            return [
                'products' => self::defaultProducts(),
                'dbStatus' => 'needs_migrate',
                'dbMessage' => 'Database MySQL "ar_coffee_shop" belum diinisialisasi. Klik tombol "Inisialisasi Database Otomatis" di kanan untuk menyiapkan tabel & data awal.',
            ];
        }
    }

    public function landing(): View
    {
        $result = $this->loadProductsSafely();

        return view('home', [
            'products' => array_slice($result['products'], 0, 6),
        ]);
    }

    public function index(Request $request): View
    {
        $tableFromUrl = trim((string) $request->query('table', ''));
        if ($tableFromUrl !== '') {
            $request->session()->put('ar_customer_table', $tableFromUrl);
        }

        $customerName = (string) $request->session()->get('ar_customer_name', '');
        $customerTable = $tableFromUrl !== ''
            ? $tableFromUrl
            : (string) $request->session()->get('ar_customer_table', '');

        $result = $this->loadProductsSafely();

        return view('menu.index', [
            'products' => $result['products'],
            'dbStatus' => $result['dbStatus'],
            'dbMessage' => $result['dbMessage'],
            'customerName' => $customerName,
            'customerTable' => $customerTable,
            'tableFromUrl' => $tableFromUrl,
        ]);
    }

    public function setupDatabase(): RedirectResponse
    {
        try {
            $host = config('database.connections.mysql.host', '127.0.0.1');
            $port = config('database.connections.mysql.port', '3306');
            $database = config('database.connections.mysql.database', 'ar_coffee_shop');
            $username = config('database.connections.mysql.username', 'root');
            $password = config('database.connections.mysql.password', '');

            $pdo = new PDO("mysql:host={$host};port={$port}", $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $safeDb = str_replace('`', '``', $database);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            DB::purge('mysql');
            Artisan::call('migrate', ['--seed' => true, '--force' => true]);

            return back()->with('setup_success', 'Database MySQL "'.$database.'" beserta tabel dan menu awal berhasil dibuat!');
        } catch (\Throwable $e) {
            return back()->with('setup_error', 'Gagal terhubung ke MySQL XAMPP. Pastikan modul MySQL di XAMPP Control Panel sudah di-Start terlebih dahulu.');
        }
    }

    public function saveCustomerSession(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:60'],
            'table_number' => ['nullable', 'string', 'max:20'],
        ]);

        $request->session()->put('ar_customer_name', trim($validated['customer_name']));
        if (! empty($validated['table_number'])) {
            $request->session()->put('ar_customer_table', trim($validated['table_number']));
        }

        return response()->json(['status' => 'ok']);
    }

    public function storeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:60'],
            'table_number' => ['required', 'string', 'max:20'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $customerName = trim($validated['customer_name']);
        $tableNumber = trim($validated['table_number']);

        $request->session()->put('ar_customer_name', $customerName);
        $request->session()->put('ar_customer_table', $tableNumber);

        try {
            $order = DB::transaction(function () use ($validated, $customerName, $tableNumber) {
                $productIds = collect($validated['items'])->pluck('id')->unique()->all();
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

                if ($products->isEmpty()) {
                    throw new \RuntimeException('Produk tidak ditemukan di database.');
                }

                $total = 0;
                $orderItemsPayload = [];

                foreach ($validated['items'] as $itemData) {
                    $product = $products->get($itemData['id']);
                    if (! $product) {
                        continue;
                    }

                    $qty = (int) $itemData['qty'];
                    $subtotal = $product->price * $qty;
                    $total += $subtotal;

                    $orderItemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                do {
                    $orderCode = 'ORD-' . substr((string) round(microtime(true) * 1000), -8);
                } while (Order::where('order_code', $orderCode)->exists());

                $newOrder = Order::create([
                    'order_code' => $orderCode,
                    'customer_name' => $customerName,
                    'table_number' => $tableNumber,
                    'total' => $total,
                    'payment_status' => 'Paid',
                    'status' => 'paid',
                    'is_archived' => false,
                ]);

                foreach ($orderItemsPayload as $payload) {
                    $newOrder->items()->create($payload);
                }

                return $newOrder->load('items');
            });

            return response()->json([
                'message' => 'Pembayaran dan pesanan berhasil disimpan ke MySQL.',
                'saved_to_db' => true,
                'order' => $order->toFrontendArray(),
            ], 201);
        } catch (\Throwable $e) {
            // Fallback simulasi jika MySQL XAMPP belum di-Start oleh user
            $fallbackCatalog = collect(self::defaultProducts())->keyBy('id');
            $total = 0;
            $mappedItems = [];

            foreach ($validated['items'] as $itemData) {
                $prod = $fallbackCatalog->get($itemData['id']);
                if (! $prod) {
                    continue;
                }
                $qty = (int) $itemData['qty'];
                $sub = $prod['price'] * $qty;
                $total += $sub;
                $mappedItems[] = [
                    'id' => $prod['id'],
                    'name' => $prod['name'],
                    'price' => $prod['price'],
                    'qty' => $qty,
                    'subtotal' => $sub,
                ];
            }

            $orderPayload = [
                'id' => 'ORD-' . substr((string) round(microtime(true) * 1000), -8),
                'customerName' => $customerName,
                'tableNumber' => $tableNumber,
                'total' => $total,
                'paymentStatus' => 'Paid',
                'status' => 'paid',
                'createdAt' => now()->toIso8601String(),
                'items' => $mappedItems,
            ];

            return response()->json([
                'message' => 'Pembayaran berhasil (Mode Simulasi — nyalakan MySQL XAMPP untuk menyimpan permanen).',
                'saved_to_db' => false,
                'order' => $orderPayload,
            ], 201);
        }
    }
}
