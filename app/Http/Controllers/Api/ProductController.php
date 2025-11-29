<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    public function index(Request $request)
    {
        $user = $request->user();

        // shop_owner: use their shop
        if ($user->role === 'shop_owner') {
            $shop = $user->shop;

            if (! $shop) {
                return response()->json([
                    'data' => [],
                    'message' => 'No shop found for this user',
                ]);
            }

            $products = $shop->products()->orderBy('name')->get();
        }
        // super_admin: later we can add filters; for now just empty or all
        else {
            $products = Product::with('shop')->orderBy('name')->get();
        }

        return response()->json([
            'data' => $products,
        ]);
    }

    // POST /api/products
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'shop_owner') {
            return response()->json([
                'message' => 'Only shop owners can create products for now',
            ], 403);
        }

        $shop = $user->shop;

        if (! $shop) {
            return response()->json([
                'message' => 'No shop found for this user',
            ], 422);
        }

        // Validate product data
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'nullable|string|max:100',
            'barcode'     => 'nullable|string|max:100',
            'price'       => 'required|numeric|min:0',
            'cost_price'  => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Force product to belong to this shop
        $data['shop_id'] = $shop->id;

        $product = Product::create($data);

        return response()->json([
            'data' => $product,
            'message' => 'Product created successfully',
        ], 201);
    }
}
