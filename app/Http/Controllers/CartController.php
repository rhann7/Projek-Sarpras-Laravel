<?php

namespace App\Http\Controllers;

use App\Filters\CartFilters;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function ensureCartExists($user)
    {
        $cart = $user->carts()->active()->first();

        if (!$cart) {
            if ($user->carts()->active()->count() >= 3) {
                return null;
            }

            $cart = Cart::create(['user_id' => $user->id]);

            $this->logActivity(
                $user->id,
                'Pembuatan',
                'Cart',
                $cart->id,
                "{$user->name} membuat keranjang."
            );
        }

        return $cart;
    }

    private function authorizeCartAccess(Cart $cart)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $cart->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke keranjang ini.');
        }
    }


    public function index(Request $request)
    {
        $carts = CartFilters::apply($request)->get();

        return $this->jsonOrView(
            ['data' => $carts], 'carts.index',
            compact('carts')
        );
    }

    public function show(Cart $cart)
    {
        $this->authorizeCartAccess($cart);
        $cart->load('cartItems.unit.item', 'cartItems.unit.location');

        return $this->jsonOrView(
            ['data' => $cart], 'carts.show',
            compact('cart')
        );
    }


    public function store()
    {
        $user = Auth::user();
        $cart = $this->ensureCartExists($user);

        if (!$cart) {
            return back()->withErrors('Maksimal 3 keranjang aktif diperbolehkan.');
        }

        return $this->jsonOrView(
            ['data' => $cart],
            redirect()->route('carts.index')
        );
    }

    public function addItem(Request $request, Cart $cart)
    {
        $this->authorizeCartAccess($cart);

        $validated = $request->validate([
            'unit_id'   => 'required|array',
            'unit_id.*' => 'exists:units,id'
        ]);

        $unavailable = [];

        foreach ($validated['unit_id'] as $unitId) {
            $unit = Unit::where('id', $unitId)->where('status', 'available')->first();

            if (!$unit) {
                $unavailable[] = $unitId;
                continue;
            }

            $exists = $cart->cartItems()->where('unit_id', $unitId)->exists();

            if (!$exists) {
                $cart->cartItems()->create(['unit_id' => $unitId]);
                $unit->update(['status' => 'reserved']);
            }
        }

        $this->logActivity(
            $cart->user_id, 
            'Penambahan', 
            'CartItem', 
            $cart->id, 
            'Penambahan barang ke keranjang oleh ' . $cart->user->name
        );

        return $this->jsonOrView(
            ['message' => 'Barang berhasil ditambahkan', 'unavailable' => $unavailable],
            route('carts.index')
        );
    }

    public function removeItem(Cart $cart, CartItem $cartItem)
    {
        $this->authorizeCartAccess($cart);

        $cartItem->unit->update(['status' => 'available']);
        $cartItem->delete();

        $this->logActivity(
            $cart->user_id, 
            'Penghapusan', 
            'CartItem', 
            $cart->id, 
            'Penghapusan barang dari keranjang oleh ' . $cart->user->name
        );

        return $this->jsonOrView(
            ['message' => 'Barang berhasil dihapus'],
            redirect()->route('carts.show', compact('cart'))
        );
    }

    public function destroy(Cart $cart)
    {
        $cart = Cart::with('cartItems')->findOrFail($cart->id);
        $this->authorizeCartAccess($cart);

        foreach ($cart->cartItems as $item) {
            $item->unit->update(['status' => 'available']);
            $item->delete();
        }

        $cart->delete();

        $this->logActivity(
            $cart->user_id, 
            'Penghapusan', 
            'Cart', 
            $cart->id, 
            'Penghapusan keranjang oleh admin.'
        );        

        return $this->jsonOrRedirect(['message' => 'Keranjang berhasil dihapus'], 
            route('users.show')
        );
    }

    public function getOrCreateCart()
    {
        $user = Auth::user();
        $cart = $this->ensureCartExists($user);

        if (!$cart) {
            return response()->json(['message' => 'Maksimal 3 keranjang aktif diperbolehkan.'], 422);
        }

        return response()->json(['data' => $cart]);
    }
}