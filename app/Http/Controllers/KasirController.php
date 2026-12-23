<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        return view('kasir.index', [
            'user' => Auth::user(),
        ]);
    }

    public function qr(): View
    {
        return view('kasir.qr', [
            'menuUrl' => url('/menu'),
        ]);
    }

    public function getOrders(): JsonResponse
    {
        $orders = Order::with('items')
            ->where('is_archived', false)
            ->orderByDesc('created_at')
            ->get();

        $stats = [
            'paid' => $orders->where('status', 'paid')->count(),
            'processing' => $orders->where('status', 'processing')->count(),
            'done' => $orders->where('status', 'done')->count(),
        ];

        return response()->json([
            'orders' => $orders->map(fn (Order $o) => $o->toFrontendArray())->values(),
            'stats' => $stats,
        ]);
    }

    public function updateOrderStatus(Request $request, string $orderCode): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:paid,processing,done'],
        ]);

        $order = Order::with('items')->where('order_code', $orderCode)->firstOrFail();
        $order->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status pesanan diperbarui',
            'order' => $order->toFrontendArray(),
        ]);
    }

    public function clearDoneOrders(): JsonResponse
    {
        $updated = Order::where('is_archived', false)
            ->where('status', 'done')
            ->update(['is_archived' => true]);

        return response()->json([
            'message' => 'Pesanan selesai dibersihkan',
            'archived_count' => $updated,
        ]);
    }

    public function getTransactions(): JsonResponse
    {
        $transactions = Order::with('items')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Order $o) => [
                'id' => $o->order_code,
                'customer_name' => $o->customer_name,
                'table_number' => $o->table_number,
                'total' => $o->total,
                'status' => $o->payment_status,
                'order_status' => $o->status,
                'date' => $o->created_at?->toIso8601String(),
                'items' => $o->items->map(fn ($i) => [
                    'name' => $i->product_name,
                    'price' => $i->price,
                    'qty' => $i->qty,
                    'subtotal' => $i->subtotal,
                ])->values(),
            ]);

        return response()->json([
            'transactions' => $transactions,
        ]);
    }

    public function clearTransactions(): JsonResponse
    {
        Order::query()->delete();

        return response()->json([
            'message' => 'Riwayat transaksi berhasil dihapus',
        ]);
    }

    public function getProducts(): JsonResponse
    {
        $products = Product::orderBy('id')->get();

        return response()->json([
            'products' => $products,
        ]);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Minuman,Makanan'],
            'price' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product = Product::create([
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'image' => $validated['image'] ?: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop&auto=format',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan',
            'product' => $product,
        ], 201);
    }

    public function updateProduct(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Minuman,Makanan'],
            'price' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $product->update([
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'image' => $validated['image'] ?: $product->image,
            'is_active' => $validated['is_active'] ?? $product->is_active,
        ]);

        return response()->json([
            'message' => 'Menu berhasil diperbarui',
            'product' => $product,
        ]);
    }

    public function destroyProduct(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus',
        ]);
    }
}
