<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionDetail;



class TransactionController extends Controller
{
    //
    public function checkout() {
        $user = auth()->user();
        $cartItems = $user->carts()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout', compact('cartItems', 'totalPrice'));
    }

    public function process(Request $request) {
        $request->validate([
            'shipping_address' => 'required|string',
        ]);

        $user = auth()->user();
        $cartItems = $user->carts()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            $transaction = DB::transaction(function () use ($user, $cartItems, $request) {
                $totalPrice = 0;
                $lines = [];

                // Lock products and verify latest stock before making any changes
                foreach ($cartItems as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);

                    if (!$product || $item->quantity > $product->stock) {
                        throw new \Exception('Not enough stock for ' . ($product->name ?? $item->product->name) . '.');
                    }

                    $totalPrice += $product->price * $item->quantity;
                    $lines[] = [$product, $item->quantity];
                }

                // Create the transaction
                $transaction = $user->transactions()->create([
                    'total_price'      => $totalPrice,
                    'shipping_address' => $request->shipping_address,
                ]);

                // Attach products to the transaction and reduce stock
                foreach ($lines as [$product, $qty]) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $product->id,
                        'quantity'       => $qty,
                        'price'          => $product->price,   // price at time of purchase
                    ]);
                    $product->decrement('stock', $qty);
                }

                // Clear the user's cart
                $user->carts()->delete();

                return $transaction;
            });
    } catch (\Exception $e) {
        return redirect()->route('cart.index')->with('error', $e->getMessage());
    }

    return redirect()->route('transactions.show', $transaction)->with('success', 'Transaction completed successfully.');
    }

    public function show(Transaction $transaction) {
        abort_if($transaction->user_id !== auth()->id(), 403);
        $transaction->load('details.product');
        return view('transaction.receipt', compact('transaction'));
    }
    public function history() {
        $transactions = auth()->user()->transactions()->latest()->get();
        return view('transaction.history', compact('transactions'));
    }
}
