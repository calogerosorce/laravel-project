<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $languages = Language::all();
        return view('products.create', compact('categories', 'languages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $newProduct = new Product();
        $newProduct->title = $data['title'];
        $newProduct->price = $data['price'];
        $newProduct->category_id = $data['category_id'];
        $newProduct->description = $data['description'];
        $newProduct->stock = $data['stock'];
        $newProduct->rating = $data['rating'];

        if (array_key_exists('image', $data)) {
            $coverImagePath = Storage::putFile('uploads', $data['image']);
            $newProduct->image = $coverImagePath;
        }

        $newProduct->save();

        if ($request->has('languages')) {
            $newProduct->languages()->attach($data['languages']);
        }

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $categories = Category::all();
        $languages = Language::all();
        return view('products.show', compact('product', 'categories', 'languages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $languages = Language::all();
        return view('products.edit', compact('product', 'categories', 'languages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->all();
        $product->title = $data['title'];
        $product->price = $data['price'];
        $product->category_id = $data['category_id'];
        $product->description = $data['description'];
        $product->stock = $data['stock'];
        $product->rating = $data['rating'];

        if (array_key_exists('image', $data)) {
            if ($product->image) {
                Storage::delete($product->image);
            }
            $coverImagePath = Storage::putFile('uploads', $data['image']);
            $product->image = $coverImagePath;
        }

        $product->update();

        if ($request->has('languages')) {
            $product->languages()->sync($data['languages']);
        } else {
            $product->languages()->sync([]);
        }

        return redirect()->route('products.show', $product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::delete($product->image);
        }

        $product->delete();
        return redirect()->route('products.index');
    }
}
