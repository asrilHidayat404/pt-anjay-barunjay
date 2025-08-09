<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        // Logic to retrieve and display the list of stores
        $search = $request->query('search', '');
        $stores = Store::where('store_name', 'like', '%' . $search . '%')->paginate(10);

        return view('sales.store.list_store', compact('stores', 'search'));
    }
    public function create()
    {
        // Logic to show the form for creating a new store
        return view('sales.store.create'); // Assuming you have a view for creating stores
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'store_name' => 'required|string|max:255|unique:stores,store_name',
            'address' => 'required|string|max:255',
            'location_description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'sales_id' => 'nullable|exists:users,id_user',
            'location_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        try {
            // Handle file upload
            if ($request->hasFile('location_photo')) {
                $file = $request->file('location_photo');
                $filename = 'store_' . time() . '_' . Str::random(10) . '.' . $file->extension();
                $filePath = $file->storeAs('store_photos', $filename, 'public');
                $validated['location_photo'] = $filePath;
            }

            // Create the store record
            $store = Store::create($validated);

            return redirect()
                ->route('sales.store.index')  // Make sure this route exists
                ->with('success', 'Store created successfully.')
                ->with('store_id', $store->id_store);  // Optional: pass the new store ID

        } catch (\Exception $e) {
            // Delete the uploaded file if store creation fails
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to create store: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        // Logic to show the form for editing a store
        $store = Store::findOrFail($id);
        return view('sales.store.edit', compact('store'));
    }
    public function update(Request $request, $id)
    {
        // Validate the request data
        // dd($request->all());
        $validated = $request->validate([
            'store_name' => 'required|string|max:255|unique:stores,store_name,' . $id . ',id_store',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location_description' => 'nullable|string',
            'sales_id' => 'nullable|exists:users,id_user',
            'location_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        try {
            // Find the store to update
            $store = Store::findOrFail($id);

            // Handle file upload if a new photo is provided
            if ($request->hasFile('location_photo')) {
                // Delete the old photo if it exists
                if ($store->location_photo && Storage::disk('public')->exists($store->location_photo)) {
                    Storage::disk('public')->delete($store->location_photo);
                }

                $file = $request->file('location_photo');
                $filename = 'store_' . time() . '_' . Str::random(10) . '.' . $file->extension();
                $filePath = $file->storeAs('store_photos', $filename, 'public');
                $validated['location_photo'] = $filePath;
            }

            // Update the store record
            $store->update($validated);

            return redirect()
                ->route('sales.store.index')
                ->with('success', 'Store updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update store: ' . $e->getMessage());
        }
    }

    public function destroy(Store $store)
    {
        // dd($store);
        // Logic to delete a store
        // $store = Store::findOrFail($store);

        // Delete the store's photo if it exists
        if ($store->location_photo && Storage::disk('public')->exists($store->location_photo)) {
            Storage::disk('public')->delete($store->location_photo);
        }

        $store->delete();

        return redirect()
            ->back()
            ->with('success', 'Store deleted successfully.');
    }

    public function updateStatus(Request $request, Store $store)
    {
        $store->update([
            'status' => $request->status ? 1 : 0
        ]);

        return back()->with('success', 'Status berhasil diupdate');
    }


    public function ShowMapStores()
    {
        $centralPoint = [-7.06413017684309, 113.67451842748768]; // Your central point coordinates
        $stores = Store::all();

        return view('map.index', [
            'stores' => $stores,
            'centralPoint' => $centralPoint
        ]);
    }
}
