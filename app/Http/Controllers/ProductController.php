<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        // Logic to display the list of products
        $products = Product::all(); // Assuming you have a Product model to fetch products
        return view('admin.products.products', compact('products')); // Assuming you have a view for displaying products
    }

    public function create()
    {
        // Logic to show the form for creating a new product
        return view('admin.products.create'); // Assuming you have a view for creating products
    }

    public function store(Request $request)
    {
        // Logic to store a new product
        $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);


        Product::create($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        // Logic to show the form for editing a product
        $product = Product::findOrFail($product->id_product); // Fetch the product by its ID
        return view('admin.products.edit', compact('product')); // Assuming you have a view for editing products
    }

    public function update(Request $request, Product $product)
    {
        // Logic to update a product
        $request->validate([
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Logic to delete a product
        // dd($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
