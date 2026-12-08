<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class CartController extends Controller
{
    //
    public function index() {
        $cartItems = auth()->user()->carts()->with('product')->get();
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'totalPrice'));
    }

    public function add(Request $request) {
        
        $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) $validated['quantity'];

        $cartItem = auth()->user()->carts()->where('product_id', $product->id)->first();
        $currentQty = $cartItem ? $cartItem->quantity : 0;

        if ($currentQty + $quantity > $product->stock) {
            return back()->witherrors(['quantity' => 'Stock Unavailable']);
        }

        if ($cartItem) {
        $cartItem->increment('quantity', $quantity);
        } else {
            auth()->user()->carts()->create([
                'product_id' => $product->id,
                'quantity'   => $quantity,
            ]);
        }
        return redirect()->route('cart.index')->with('success', 'Product was added to cart.');
    }

    public function update(Request $request, Cart $cart) {
        abort_if($cart->user_id !== auth()->id(), 403);
        
        $validated =$request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update($validated);
        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function destroy(Cart $cart) {
        abort_if($cart->user_id !== auth()->id(), 403);

        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Item was removed from cart.');
    }
}
