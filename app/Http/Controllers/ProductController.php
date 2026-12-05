<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function home() {
        $products = Product::with('category')->get();
        return view('home', compact('products'));
    }

    public function search(Request $request) {
        $products = null;

        if($request->has('q')) {
            $validator = Validator::make($request->all(), ['q' => 'required']);

            if($validator->fails()) {
                return view('search', [
                    'products'  => null,
                    'errors'    => $validator->errors(),
                ]);
            }

            session(['last_search' => $request->q]);
            $products = Product::with('category')->where('name', 'like', '%' . $request->q . '%')->get();
        }

        return view('search', compact('products'));
    }

    public function show(Product $product) {
        $product->load('category');
        return view('products.show', compact('product'));
    }
}
