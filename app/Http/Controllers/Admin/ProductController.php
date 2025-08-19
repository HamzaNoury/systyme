<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request, including the images
        $validatedData = $request->validate([
            'productName' => 'required|string|max:255',
            'pageTitle' => 'required|string|max:255',
            'oldPrice' => 'required|numeric',
            'newPrice' => 'required|numeric',
            'whatsappNumber' => 'required|string|max:255',
            'videoUrl' => 'required|url',
            'image1' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image2' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image3' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'offer1Text' => 'required|string|max:255',
            'offer1Value' => 'required|numeric',
            'offer2Text' => 'required|string|max:255',
            'offer2Value' => 'required|numeric',
        ]);

        // Handle file uploads
        if ($request->hasFile('image1')) {
            $validatedData['image1'] = $request->file('image1')->store('products', 'public');
        }
        if ($request->hasFile('image2')) {
            $validatedData['image2'] = $request->file('image2')->store('products', 'public');
        }
        if ($request->hasFile('image3')) {
            $validatedData['image3'] = $request->file('image3')->store('products', 'public');
        }

        // Create the product with the validated data (including image paths)
        Product::create($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Not needed for this project
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Validate the request, images are optional on update
        $validatedData = $request->validate([
            'productName' => 'required|string|max:255',
            'pageTitle' => 'required|string|max:255',
            'oldPrice' => 'required|numeric',
            'newPrice' => 'required|numeric',
            'whatsappNumber' => 'required|string|max:255',
            'videoUrl' => 'required|url',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'offer1Text' => 'required|string|max:255',
            'offer1Value' => 'required|numeric',
            'offer2Text' => 'required|string|max:255',
            'offer2Value' => 'required|numeric',
        ]);

        // Handle file uploads if new images are provided
        if ($request->hasFile('image1')) {
            // Delete old image
            if ($product->image1) {
                Storage::disk('public')->delete($product->image1);
            }
            $validatedData['image1'] = $request->file('image1')->store('products', 'public');
        }
        if ($request->hasFile('image2')) {
            if ($product->image2) {
                Storage::disk('public')->delete($product->image2);
            }
            $validatedData['image2'] = $request->file('image2')->store('products', 'public');
        }
        if ($request->hasFile('image3')) {
            if ($product->image3) {
                Storage::disk('public')->delete($product->image3);
            }
            $validatedData['image3'] = $request->file('image3')->store('products', 'public');
        }

        $product->update($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete the associated images from storage
        if ($product->image1) {
            Storage::disk('public')->delete($product->image1);
        }
        if ($product->image2) {
            Storage::disk('public')->delete($product->image2);
        }
        if ($product->image3) {
            Storage::disk('public')->delete($product->image3);
        }

        // Delete the product from the database
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج بنجاح!');
    }
}
