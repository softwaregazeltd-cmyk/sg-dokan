<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'shop_owner') {
            abort(403);
        }

        $shop = $user->shop;

        $productsCount = $shop ? $shop->products()->count() : 0;
        $ordersCount   = $shop ? $shop->orders()->count() : 0;

        return view('owner.dashboard', compact(
            'user',
            'shop',
            'productsCount',
            'ordersCount'
        ));
    }
}
