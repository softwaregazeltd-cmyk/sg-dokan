<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // GET /api/orders  (list orders for current shop_owner, or all for admin)
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'shop_owner') {
            $shop = $user->shop;

            if (! $shop) {
                return response()->json([
                    'data' => [],
                    'message' => 'No shop found for this user',
                ]);
            }

            $orders = $shop->orders()
                ->with('items')
                ->orderByDesc('sold_at')
                ->orderByDesc('id')
                ->get();
        } else {
            // super_admin: see all orders for now
            $orders = Order::with('items', 'shop', 'user')
                ->orderByDesc('sold_at')
                ->orderByDesc('id')
                ->get();
        }

        return response()->json([
            'data' => $orders,
        ]);
    }

    // POST /api/orders  (create a sale)
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'shop_owner') {
            return response()->json([
                'message' => 'Only shop owners can create orders for now',
            ], 403);
        }

        $shop = $user->shop;

        if (! $shop) {
            return response()->json([
                'message' => 'No shop found for this user',
            ], 422);
        }

        // Validate request
        $data = $request->validate([
            'customer_name'   => 'nullable|string|max:255',
            'customer_phone'  => 'nullable|string|max:50',
            'discount'        => 'nullable|numeric|min:0',
            'payment_method'  => 'required|in:cash,card,mobile,other',
            'items'           => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.price'      => 'required|numeric|min:0',
        ]);

        $discount = $data['discount'] ?? 0;

        // Use transaction to keep order & items consistent
        $order = DB::transaction(function () use ($data, $shop, $user, $discount) {
            $subtotal = 0;

            // calculate subtotal
            foreach ($data['items'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $total = max($subtotal - $discount, 0);

            // Create order
            $order = Order::create([
                'shop_id'        => $shop->id,
                'user_id'        => $user->id,
                'customer_name'  => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'total'          => $total,
                'payment_method' => $data['payment_method'],
                'sold_at'        => now(),
            ]);

            // Create order items
            foreach ($data['items'] as $itemData) {
                $product = Product::find($itemData['product_id']);

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $itemData['price'],
                    'quantity'     => $itemData['quantity'],
                    'line_total'   => $itemData['price'] * $itemData['quantity'],
                ]);
            }

            return $order->load('items');
        });

        return response()->json([
            'data'    => $order,
            'message' => 'Order created successfully',
        ], 201);
    }
}
