<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerProductController extends Controller
{
    protected function ensureOwner()
    {
        $user = Auth::user();
        if ($user->role !== 'shop_owner') {
            abort(403);
        }

        $shop = $user->shop;
        if (! $shop) {
            abort(404, 'No shop linked to this user.');
        }

        return [$user, $shop];
    }

    public function index(Request $request)
    {
        [$user, $shop] = $this->ensureOwner();

        $q = $request->input('q'); // search term

        $productsQuery = $shop->products()->with('category')->orderBy('name');

        if ($q) {
            $productsQuery->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products   = $productsQuery->get();
        $categories = $shop->categories()->orderBy('name')->get();

        return view('owner.products.index', compact('user', 'shop', 'products', 'q', 'categories'));
    }



    public function store(Request $request)
    {
        [$user, $shop] = $this->ensureOwner();

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'sku'         => 'nullable|string|max:100',
            'cost_price'  => 'nullable|numeric|min:0',
            'status'      => 'required|in:active,inactive',
            'category_id' => 'nullable|integer',
        ]);

        // Ensure category belongs to this shop (if selected)
        if (!empty($data['category_id'])) {
            $belongs = $shop->categories()
                ->where('id', $data['category_id'])
                ->exists();

            if (!$belongs) {
                return back()
                    ->withErrors(['category_id' => 'Invalid category selected.'])
                    ->withInput();
            }
        } else {
            $data['category_id'] = null;
        }

        $data['shop_id'] = $shop->id;

        Product::create($data);

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Product created successfully.');
    }



    public function edit(Product $product)
    {
        [$user, $shop] = $this->ensureOwner();

        // Make sure this product belongs to this shop
        if ($product->shop_id !== $shop->id) {
            abort(403);
        }

        return view('owner.products.edit', compact('user', 'shop', 'product'));
    }

    public function update(Request $request, Product $product)
    {
        [$user, $shop] = $this->ensureOwner();
    
        if ($product->shop_id !== $shop->id) {
            abort(403);
        }
    
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'sku'         => 'nullable|string|max:100',
            'cost_price'  => 'nullable|numeric|min:0',
            'status'      => 'required|in:active,inactive',
            'category_id' => 'nullable|integer',
        ]);
    
        if (!empty($data['category_id'])) {
            $belongs = $shop->categories()
                ->where('id', $data['category_id'])
                ->exists();
    
            if (!$belongs) {
                return back()
                    ->withErrors(['category_id' => 'Invalid category selected.'])
                    ->withInput();
            }
        } else {
            $data['category_id'] = null;
        }
    
        $product->update($data);
    
        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        [$user, $shop] = $this->ensureOwner();

        if ($product->shop_id !== $shop->id) {
            abort(403);
        }

        $product->delete();

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Product deleted.');
    }
}
