<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;

class ShopController extends Controller
{
    // GET /api/shop  (shop owner: his shop, admin: null)
    public function myShop(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'data' => $user->shop, // will be null for super_admin (no shop)
        ]);
    }

    // GET /api/admin/shops  (super admin only)
    public function allShops(Request $request)
    {
        $user = $request->user();

        // Only super_admin should see this
        if ($user->role !== 'super_admin') {
            return response()->json([
                'message' => 'Forbidden',
            ], 403);
        }

        return response()->json([
            'data' => Shop::all(),
        ]);
    }

    // GET /api/shops  (for now: same as allShops for super_admin, own shop for owner)
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'super_admin') {
            $shops = Shop::all();
        } else {
            $shops = $user->shop ? [$user->shop] : [];
        }

        return response()->json([
            'data' => $shops,
        ]);
    }
}
