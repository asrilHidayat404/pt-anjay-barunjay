<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductInController extends Controller
{
    public function indexStockIn()
    {
        $productIns = ProductIn::with('product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.products.products_in.list_product_in', compact('productIns'));
    }


    public function createStockIn()
    {
        // Logic to show the form for creating a product in stock
        $products = Product::all(); // Fetch all products to select from
        // dd($products);
        return view('admin.products.products_in.create', compact('products')); // Assuming you have a view for creating products in stock

    }

    public function storeProductIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id_product',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // Simpan histori barang masuk
            ProductIn::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'previous_stock' => Product::findOrFail($request->product_id)->stock,
                'current_stock' => Product::findOrFail($request->product_id)->stock + $request->quantity,
                'received_at' => now(),
            ]);

            // Tambah stok produk
            $product = Product::findOrFail($request->product_id);
            $product->increment('stock', $request->quantity);
        });

        return redirect()->route('admin.products.index')->with('success', 'Product stock has been increased successfully.');
    }
}
