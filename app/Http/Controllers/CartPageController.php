<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartPageController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $cartId = DB::table('carts')->where('user_id', $userId)->value('id');

        $items = [];
        if ($cartId) {
            $items = DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->orderByDesc('id')
                ->get();
        }

        $totalQty = collect($items)->sum('qty');
        $totalPrice = collect($items)->sum(fn($it) => ($it->qty ?? 0) * ($it->price ?? 0));

        return view('cart', compact('items', 'totalQty', 'totalPrice'));
    }
}