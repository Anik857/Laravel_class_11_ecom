<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //*INDEX
    public function index(){
        // dd('Product Controller');
        return view('backend.product.index');
    }

    //* PRODUCT IMAGES
    public function productImages(){
        return view('backend.product.images');
    }

    //* STORE PRODUCT IMAGES
    public function storeProductImages(Request $request){
        dd($request->all());
        // $request->validate([
        //     'product_image' => 'required',
        //     'product_image.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        // ]);
    }





}
