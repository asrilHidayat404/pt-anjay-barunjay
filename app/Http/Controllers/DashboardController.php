<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role_id === 1) {
            // Store statistics
            $totalStores = Store::count();
            $activeStores = Store::where('status', '1')->count();
            $inactiveStores = $totalStores - $activeStores;

            // Monthly sales data (last 6 months)
            $salesData = [
                'months' => [],
                'totals' => []
            ];

            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $salesData['months'][] = $date->format('M Y');
                $salesData['totals'][] = Order::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('total_price');
            }

            // Recent orders
            $recentOrders = Order::with(['store', 'product'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'totalStores',
                'activeStores',
                'inactiveStores',
                'salesData',
                'recentOrders'
            ));
            // Admin dashboard view
            // return view('dashboard', compact('user'));
        } elseif ($user->role_id === 2) {
            // Sales dashboard view
            return view('dashboard', compact('user'));
        } else {
            // Role tidak dikenali
            abort(403, 'Akses ditolak.');
        }
    }
}
