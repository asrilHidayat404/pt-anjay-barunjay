<?php

namespace App\Http\Controllers;

use App\Models\ProductOut;
use Illuminate\Http\Request;

class ProductOutController extends Controller
{
    public function index()
    {
        // Logic to display the list of products out
        $productsOut = ProductOut::paginate(10); // Assuming you have a ProductOut model

        return view('admin.products.products_out.list_product_out', compact('productsOut'));
    }
}
