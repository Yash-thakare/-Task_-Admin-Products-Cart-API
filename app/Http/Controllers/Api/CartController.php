<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $cart = auth()->user()->cart ?? Cart::create(['user_id' => auth()->id()]);
        $cart->load('items.product');
        return response()->json(['items' => $cart->items, 'total' => $cart->total()]);
    }

    public function store(AddToCartRequest $request)
    {
        $cart = auth()->user()->cart ?? Cart::create(['user_id' => auth()->id()]);
        $product = Product::findOrFail($request->product_id);
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->update(['qty' => $item->qty + ($request->qty ?? 1)]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'qty' => $request->qty ?? 1,
                'price_at_time' => $product->price,
            ]);
        }

        return response()->json(['message' => 'Added to cart'], 201);
    }

    public function update(UpdateCartItemRequest $request, $product_id)
    {
        $cart = auth()->user()->cart;
        $item = $cart->items()->where('product_id', $product_id)->firstOrFail();
        $item->update(['qty' => $request->qty]);
        return response()->json(['message' => 'Updated']);
    }

    public function destroy($product_id)
    {
        $cart = auth()->user()->cart;
        $cart->items()->where('product_id', $product_id)->delete();
        return response()->json(['message' => 'Removed']);
    }


    public function checkout()
    {
        $cart = auth()->user()->cart;
        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Cart empty'], 400);
        }

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->qty) {
                return response()->json(['message' => "Insufficient stock for {$item->product->name}"], 400);
            }
        }

        foreach ($cart->items as $item) {
            $item->product->decrement('stock', $item->qty);
        }

        $cart->items()->delete();
        return response()->json(['message' => 'Checkout successful'], 200);
    }
}
