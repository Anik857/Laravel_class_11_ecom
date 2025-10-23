<?php

namespace App\Http\Controllers\Backend\Product;

use Faker\Provider\Image;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Images\Images;
use SweetAlert2\Laravel\Swal;
use App\Models\Product\Product;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    //*INDEX
    public function index()
    {
        // dd('Product Controller');
        $categories = Category::get();
        // dd($categories);
        return view('backend.product.index', compact('categories'));
    }

    //* PRODUCT IMAGES
    public function productImages()
    {
        $products = Product::get();
        return view('backend.product.images', compact('products'));
    }

    //* STORE PRODUCT IMAGES
    public function storeProductImages(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'product' => 'required',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '-' . $image->getClientOriginalName();
                $image->storeAs('uploads/product/', $imageName, 'public');
                Images::create([
                    'product_id' => $request->product,
                    'image' => $imageName,
                ]);
            }
        }
        Swal::success([
            'title' => 'Product Images Added Successfully!',
        ]);
        return redirect()->route('product.images-show');
    }

    //* SHOW PRODUCT IMAGES
    public function showProductImages()
    {
        $products = Product::with('images')->get();
        // dd($products);
        return view('backend.product.showImages', compact('products'));
    }

    //* EDIT PRODUCT IMAGES
    public function editProductImages($id)
    {
        $productImageEdit = Product::with('images')->find($id);
        // dd($productImageEdit);
        return view('backend.product.editImages', compact('productImageEdit'));
    }

    //* DELETE PRODUCT IMAGE
    public function deleteProductImage($id)
    {
        $deleteImage = Images::find($id);
        $deleteImage->delete();
        Swal::success([
            'title' => 'Product Image Deleted Successfully!',
        ]);
        return back();
    }

    //* UPDATE PRODUCT IMAGES
    public function updateProductImages(Request $request, $id)
    {
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '-' . $image->getClientOriginalName();
                $image->storeAs('uploads/product/', $imageName, 'public');
                Images::create([
                    'product_id' => $id,
                    'image' => $imageName,
                ]);
            }
        }
        Swal::success([
            'title' => 'Product Images Added Successfully!',
        ]);
        return back();
    }

        //* DELETE PRODUCT IMAGES
    public function deleteProductImages($id){
        $deleteImages = Product::find( $id);
        $deleteImages->delete();
        Swal::success([
            'title' => 'All Product Images Deleted Successfully!',
        ]);
        return back();
    }

    //* STORE PRODUCT
    public function storeProduct(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'state' => 'required',
            'price' => 'required',
            'status' => 'required',
        ]);

        $product = new Product();
        $product->title = $request->title;
        $product->slug = time() . '-' . Str::slug($request->title);
        $product->category_id = $request->state;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->status = $request->status;
        $product->description = $request->description;
        $product->save();
        Swal::success([
            'title' => 'New Product Added Successfully!',
        ]);
        return redirect()->route('product.show');
    }

    //* SHOW PRODUCT
    public function showProduct()
    {
        $products = Product::latest()->simplePaginate(5);
        return view('backend.product.showProduct', compact('products'));
    }

    //* EDIT PRODUCT
    public function editProduct($id)
    {
        $editProduct = Product::find($id);
        // dd($editProduct);
        $categories = Category::get();
        return view('backend.product.editProduct', compact('editProduct', 'categories'));
    }

    //* UPDATE PRODUCT
    public function updateProduct(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'state' => 'required',
            'price' => 'required',
            'status' => 'required',
        ]);

        $product = Product::find($id);
        $product->title = $request->title;
        $product->slug = time() . '-' . Str::slug($request->title);
        $product->category_id = $request->state;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->status = $request->status;
        $product->description = $request->description;
        $product->save();
        Swal::success([
            'title' => 'Product Updated Successfully!',
        ]);
        return redirect()->route('product.show');
    }

    //*DELETE PRODUCT
    public function deleteProduct($id)
    {
        $deleteProduct = Product::find($id);
        $deleteProduct->delete();
        Swal::success([
            'title' => 'Product Deleted Successfully!',
        ]);
        return back();
    }
}
