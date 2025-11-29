<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Shop;
use App\Models\Order;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'super_admin') {
            abort(403);
        }

        // Simple stats for now
        $shopsCount    = Shop::count();
        $productsCount = Product::count();
        $ordersCount   = Order::count();

        return view('admin.dashboard', compact(
            'user',
            'shopsCount',
            'productsCount',
            'ordersCount'
        ));
    }
}
