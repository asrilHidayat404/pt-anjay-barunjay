<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOut;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        // Logic to display the list of orders
        // Assuming you have an Order model and a view for listing orders
        $orders = Order::paginate(10); // Adjust as necessary
        // dd($orders);
        return view('admin.orders.list_order', compact('orders'));
    }
    public function salesIndex()
    {
        // Logic to display the list of orders
        // Assuming you have an Order model and a view for listing orders
        $orders = Order::where('sales_id', Auth::user()->id_user)->paginate(10); // Adjust as necessary

        return view('sales.order.list_order', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        $stores = Store::all();

        return view('sales.order.create', compact('products', 'stores'));
    }
    public function store(Request $request)
    {
        // dd(Auth::user()->id_user);
        // Validate and process the order creation
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id_product',
            'store_id' => 'required|exists:stores,id_store',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'payment_file' => 'required|file|mimes:jpg,png,jpeg,pdf|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('payment_file')) {
            $filePath = $request->file('payment_file')->store('payments', 'public');
            $validated['payment_file'] = $filePath;
        }

        // Create the order
        Order::create([
            'product_id' => $validated['product_id'],
            'sales_id' => Auth::user()->id_user, // Assuming the user is authenticated
            'store_id' => $validated['store_id'],
            'quantity' => $validated['quantity'],
            'total_price' => $validated['total_price'],
            'payment_file' => $validated['payment_file'],
        ]);

        return redirect()->route('sales.order.create')->with('success', 'Order created successfully.');
    }

    public function approve($id)
    {
        $order = Order::with('product')->findOrFail($id);

        DB::beginTransaction();

        try {
            // Update order status
            $order->update([
                'status' => 'approved',
                'delivery_status' => 'processing'
            ]);

            // Get the product associated with the order
            $product = $order->product;
            $previousStock = $product->stock;

            // Validate stock
            if ($product->stock < $order->quantity) {
                throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$product->stock}, Required: {$order->quantity}");
            }

            // Calculate new stock
            $currentStock = $previousStock - $order->quantity;

            // Update product stock
            $product->update(['stock' => $currentStock]);

            // Record product out
            ProductOut::create([
                'product_id' => $product->id_product,
                'quantity' => $order->quantity,
                'previous_stock' => $previousStock,
                'current_stock' => $currentStock,
                'order_id' => $order->id_order
            ]);

            DB::commit();

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order approved successfully and product stock updated.');
        } catch (\Exception $e) {
            DB::rollBack();


            return redirect()->back()
                ->with('error', 'Failed to approve order: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'rejected';
        $order->save();

        return redirect()->route('admin.orders.index')->with('success', 'Order rejected successfully.');
    }

    public function complete($id)
    {
        $order = Order::findOrFail($id);
        $order->delivery_status = 'delivered'; // Update delivery status to delivered
        $order->delivery_date = now(); // Set the delivery date to now
        $order->save();

        return redirect()->route('sales.orders.index')->with('success', 'Order completed successfully.');
    }
}
