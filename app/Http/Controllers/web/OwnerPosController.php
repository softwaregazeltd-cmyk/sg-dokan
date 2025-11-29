<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OwnerPosController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'shop_owner') {
            abort(403);
        }

        $shop = $user->shop;

        if (! $shop) {
            abort(404, 'No shop linked to this user');
        }

        // For now: load all products of this shop (later we can paginate/search server-side)
        $products = $shop->products()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('owner.pos', compact('user', 'shop', 'products'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'shop_owner') {
            abort(403);
        }

        $shop = $user->shop;

        if (! $shop) {
            return back()->with('error', 'No shop found for this user.');
        }

        $request->validate([
            'payment_method' => 'required|in:cash,card,mobile,other',
            'discount'       => 'nullable|numeric|min:0',
            'items_json'     => 'required|string',
        ]);

        $items = json_decode($request->input('items_json'), true);

        if (! is_array($items) || count($items) === 0) {
            return back()->with('error', 'No items in cart.');
        }

        $discount = (float) ($request->input('discount') ?? 0);

        // Use transaction like API to keep order + items consistent
        $order = DB::transaction(function () use ($items, $shop, $user, $discount, $request) {
            $subtotal = 0;

            // Calculate subtotal & validate items
            foreach ($items as $item) {
                // Expect: ['product_id' => ..., 'quantity' => ..., 'price' => ...]
                if (
                    ! isset($item['product_id'], $item['quantity'], $item['price'])
                    || $item['quantity'] < 1
                    || $item['price'] < 0
                ) {
                    continue;
                }

                $subtotal += $item['price'] * $item['quantity'];
            }

            if ($subtotal <= 0) {
                throw new \RuntimeException('Subtotal must be greater than zero.');
            }

            $total = max($subtotal - $discount, 0);

            $order = Order::create([
                'shop_id'        => $shop->id,
                'user_id'        => $user->id,
                'customer_name'  => $request->input('customer_name') ?: null,
                'customer_phone' => $request->input('customer_phone') ?: null,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'total'          => $total,
                'payment_method' => $request->input('payment_method'),
                'sold_at'        => now(),
            ]);

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if (! $product) {
                    continue;
                }

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $item['price'],
                    'quantity'     => $item['quantity'],
                    'line_total'   => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        return redirect()
            ->route('owner.pos')
            ->with('success', 'Sale completed. Order ID: ' . $order->id);
    }
}
