<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'today_orders' => Order::whereDate('created_at', Carbon::today())->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total'),
            'today_revenue' => Order::where('status', 'completed')
                ->whereDate('created_at', Carbon::today())
                ->sum('total'),
            'total_menu_items' => MenuItem::count(),
            'available_tables' => Table::where('status', 'available')->count(),
            'total_customers' => User::count(),
        ];

        // Recent Orders
        $recentOrders = Order::with(['user', 'table', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Popular Menu Items
        $popularItems = MenuItem::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        // Orders by Status
        $ordersByStatus = [
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'preparing' => Order::where('status', 'preparing')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'recentOrders', 'popularItems', 'ordersByStatus'));
    }
}
