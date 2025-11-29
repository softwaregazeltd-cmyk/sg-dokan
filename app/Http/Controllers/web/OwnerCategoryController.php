<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerCategoryController extends Controller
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

    public function index()
    {
        [$user, $shop] = $this->ensureOwner();

        $categories = $shop->categories()->orderBy('name')->get();

        return view('owner.settings.categories.index', compact('user', 'shop', 'categories'));
    }

    public function store(Request $request)
    {
        [$user, $shop] = $this->ensureOwner();

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data['shop_id'] = $shop->id;

        Category::create($data);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        [$user, $shop] = $this->ensureOwner();

        if ($category->shop_id !== $shop->id) {
            abort(403);
        }

        return view('owner.settings.categories.edit', compact('user', 'shop', 'category'));
    }

    public function update(Request $request, Category $category)
    {
        [$user, $shop] = $this->ensureOwner();

        if ($category->shop_id !== $shop->id) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($data);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        [$user, $shop] = $this->ensureOwner();

        if ($category->shop_id !== $shop->id) {
            abort(403);
        }

        $category->delete();

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Category deleted.');
    }
}
