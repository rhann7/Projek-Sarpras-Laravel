<?php

namespace App\Filters;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartFilters
{
    public static function apply(Request $request)
    {
        $query = Cart::with(['user', 'cartItems.unit' => fn ($q) => $q->with(['item.category', 'location'])]);

        if ($search = $request->input('search')) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%$search%"));
        }

        return $query;
    }
}