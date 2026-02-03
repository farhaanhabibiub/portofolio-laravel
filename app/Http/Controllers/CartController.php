<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function cartId()
    {
        $userId = Auth::id();

        $cart = DB::table('carts')->where('user_id', $userId)->first();
        if ($cart)
            return $cart->id;

        DB::table('carts')->insert([
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('carts')->where('user_id', $userId)->value('id');
    }

    public function summary()
    {
        $cartId = $this->cartId();

        $totalQty = (int) DB::table('cart_items')->where('cart_id', $cartId)->sum('qty');
        $totalPrice = (int) DB::table('cart_items')->where('cart_id', $cartId)->sum(DB::raw('qty * COALESCE(price,0)'));

        return response()->json([
            'ok' => true,
            'count' => $totalQty,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:20'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
            'name' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'integer'],
            'img' => ['nullable', 'string', 'max:255'],
            'href' => ['nullable', 'string', 'max:255'],
        ]);

        $cartId = $this->cartId();

        $existing = DB::table('cart_items')
            ->where('cart_id', $cartId)
            ->where('product_id', $data['product_id'])
            ->where('color', $data['color'] ?? null)
            ->where('size', $data['size'] ?? null)
            ->first();

        if ($existing) {
            DB::table('cart_items')->where('id', $existing->id)->update([
                'qty' => $existing->qty + $data['qty'],
                'updated_at' => now(),
            ]);
        } else {
            DB::table('cart_items')->insert([
                'cart_id' => $cartId,
                'product_id' => $data['product_id'],
                'color' => $data['color'] ?? null,
                'size' => $data['size'] ?? null,
                'qty' => $data['qty'],
                'name' => $data['name'] ?? null,
                'price' => $data['price'] ?? null,
                'img' => $data['img'] ?? null,
                'href' => $data['href'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->summary();
    }

    public function remove(Request $request)
{
    $data = $request->validate([
        'item_id' => ['required', 'integer'],
    ]);

    $cartId = $this->cartId();

    $deleted = DB::table('cart_items')
        ->where('cart_id', $cartId)
        ->where('id', $data['item_id'])
        ->delete();

    if (!$deleted) {
        return response()->json(['ok' => false, 'message' => 'Item tidak ditemukan'], 404);
    }

    return $this->summary();
}

}