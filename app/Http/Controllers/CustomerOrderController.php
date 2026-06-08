<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    /**
     * Halaman order customer dari QR code
     */
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $category = $request->query('category', 'all');
        $tableNumber = $request->query('table', '');

        $query = Product::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($category !== 'all') {
            $query->where('type', $category);
        }

        $products = $query->paginate(12);
        $categories = Product::distinct('type')->pluck('type')->toArray();

        return view('order.customer-order', compact('products', 'categories', 'search', 'category', 'tableNumber'));
    }

    /**
     * Submit order dari customer
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'nullable|string|max:100',
            'table_number'   => 'required|string|max:20',
            'items'          => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1|max:100',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $itemCount = 0;

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalPrice += $subtotal;
                $itemCount++;
            }

            $order = Order::create([
                'customer_name'  => $request->customer_name ?? 'Guest',
                'table_number'   => $request->table_number,
                'total_price'    => $totalPrice,
                'status'         => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'cash',
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "✅ Pesanan berhasil dikirim! ({$itemCount} item, Rp " . number_format($totalPrice, 0, ',', '.') . ")",
                'order_id' => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Tampilkan success order
     */
    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        return view('order.customer-success', compact('order'));
    }
}
