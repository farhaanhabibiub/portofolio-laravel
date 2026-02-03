<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index()
    {
        $items = DB::table('wishlists')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('wishlist', compact('items'));
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:20'],
            'name' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'integer'],
            'img' => ['nullable', 'string', 'max:255'],
            'href' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = Auth::id();

        $existing = DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('product_id', $data['product_id'])
            ->where('color', $data['color'] ?? null)
            ->where('size', $data['size'] ?? null)
            ->first();

        // WishlistController.php (toggle)

        if ($existing) {
            DB::table('wishlists')->where('id', $existing->id)->delete();
            return response()->json([
                'ok' => true,
                'action' => 'removed',
                'liked' => false,
            ]);
        }

        DB::table('wishlists')->insert([
            'user_id' => $userId,
            'product_id' => $data['product_id'],
            'color' => $data['color'] ?? null,
            'size' => $data['size'] ?? null,
            'name' => $data['name'] ?? null,
            'price' => $data['price'] ?? null,
            'img' => $data['img'] ?? null,
            'href' => $data['href'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'action' => 'added',
            'liked' => true,
        ]);
    }

    public function status(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'string', 'max:20'],
        ]);

        $userId = Auth::id();

        $exists = DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('product_id', $data['product_id'])
            ->where('color', $data['color'] ?? null)
            ->where('size', $data['size'] ?? null)
            ->exists();

        return response()->json([
            'ok' => true,
            'liked' => (bool) $exists,
        ]);
    }


}
