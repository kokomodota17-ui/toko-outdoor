<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Halaman Katalog & Riwayat Pesanan Customer
    public function catalog()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        $myOrders = Order::with('product')->where('user_id', Auth::id())->latest()->get();
        return view('orders.catalog', compact('products', 'myOrders'));
    }

    // Customer membuat pesanan
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->qty > $product->stock) {
            return back()->with('error', 'Stok barang tidak mencukupi! Tersisa: ' . $product->stock);
        }

        DB::transaction(function () use ($request, $product) {
            Order::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'invoice_number' => 'ORD-' . date('YmdHis'),
                'qty' => $request->qty,
                'total_price' => $product->price * $request->qty,
                'status' => 'pending',
            ]);

            $product->decrement('stock', $request->qty);
        });

        return back()->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi Kasir.');
    }

    // Halaman Kasir mengelola semua pesanan masuk
    public function index()
    {
        $orders = Order::with(['user', 'product'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    // Kasir mengubah status pesanan (selesai / batal)
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,selesai,batal',
        ]);

        // Jika dibatalkan dari status non-batal, kembalikan stok produk
        if ($request->status === 'batal' && $order->status !== 'batal') {
            $order->product->increment('stock', $order->qty);
        }

        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan ' . $order->invoice_number . ' diperbarui!');
    }
}