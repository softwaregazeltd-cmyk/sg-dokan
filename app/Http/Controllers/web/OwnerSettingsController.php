<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerSettingsController extends Controller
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

    public function editShop()
    {
        [$user, $shop] = $this->ensureOwner();

        return view('owner.settings.shop', compact('user', 'shop'));
    }

    public function updateShop(Request $request)
    {
        [$user, $shop] = $this->ensureOwner();

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
        ]);

        $shop->update($data);

        return redirect()
            ->route('owner.settings.shop')
            ->with('success', 'Shop details updated successfully.');
    }
}
