<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class SalesController extends Controller
{
    public function index()
    {
        $sales = User::where('role_id', 2)->paginate(10);
        // dd($sales);
        return view('admin.sales.index', compact('sales'));
    }
    public function create()
    {
        return view('admin.sales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            // 'is_active' => 'boolean',
            // 'role_id' => 'nullable|exists:roles,id_role',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle avatar upload
        $avatarPath = null;
        if ($request->hasFile('photo')) {
            $avatarPath = $request->file('photo')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => true,
            'role_id' => 2,
            'avatar_path' => $avatarPath,
        ]);

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sales Berhasi Ditambahkan.');
    }


    public function edit(User $sales)
    {
        // dd($sales);
        $user = $sales;
        return view('admin.sales.edit', compact('user'));
    }
    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $sales): RedirectResponse
    {
        $user = $sales;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id_user . ',id_user',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_avatar' => 'nullable|boolean'
        ]);

        // Handle avatar update/removal
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar_path) {
                Storage::delete('public/' . $user->avatar_path);
            }
            $validated['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->input('remove_avatar')) {
            // Remove existing avatar
            if ($user->avatar_path) {
                Storage::delete('public/' . $user->avatar_path);
            }
            $validated['avatar_path'] = null;
        }

        // Remove temporary fields from validation
        unset($validated['avatar']);
        unset($validated['remove_avatar']);

        // Only update password if provided
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Force role_id to remain as sales (2)
        $validated['role_id'] = 2;
        // dd($validated);
        $user->update($validated);

        return redirect()->route('admin.sales.index')->with('success', 'Data sales berhasil diperbarui');
    }


    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id_user === Auth::user()->id_user) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }

        // Delete avatar if exists
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->delete();

        return redirect()->route('admin.sales.index')
            ->with('success', 'User deleted successfully.');
    }
}
