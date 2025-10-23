<?php

namespace App\Http\Controllers\Backend\Cart;

use Faker\Provider\Image;
use Illuminate\Http\Request;
use App\Models\Product\Product;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function homeCart()
    {
        $products = Product::with('images')->get();
        // dd($products);
        return view('welcome', compact('products'));
    }

    public function addToCart($id)
    {

        $product = Product::with('images')->find($id);
        // dd($product);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'title' => $product->title,
                'quantity' => 1,
                'price' => $product->price,
                'image' => $product->images->first() ? $product->images->first()->image : 'Image not found',
            ];
        }
        session()->put('cart', $cart);
        return back();
    }

    public function cartDetails(Request $request)
    {
        $cart = session('cart', []);
        return view('frontend.cart.cartDetails', compact('cart'));
    }

    public function cartUpdate(Request $request)
    {
        $cart = session('cart', []);
        if($request->type =="update"){
            $cart[$request->product_id]['quantity'] = $request->qty;
            session()->put('cart', $cart);
            $view = view('frontend.cart.cartDetails')->render();
            return response()->json(['view' => $view]);
        }
    }

    public function cartCheckout(Request $request)
    {
        return view('frontend.cart.checkout');
    }


}
