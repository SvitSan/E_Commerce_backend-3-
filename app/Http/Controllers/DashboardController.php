<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_price'),
        ];

        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentNotificationsQuery = Notification::with('user')->latest();

        if (! $user->isAdmin()) {
            $recentNotificationsQuery->where('user_id', $user->id);
        }

        $recentNotifications = $recentNotificationsQuery
            ->limit(5)
            ->get();

        $chartItems = [
            ['label' => 'Mon', 'value' => 120, 'color' => 'from-sky-400 to-sky-500'],
            ['label' => 'Tue', 'value' => 190, 'color' => 'from-indigo-400 to-indigo-500'],
            ['label' => 'Wed', 'value' => 150, 'color' => 'from-purple-400 to-purple-500'],
            ['label' => 'Thu', 'value' => 220, 'color' => 'from-pink-400 to-pink-500'],
            ['label' => 'Fri', 'value' => 180, 'color' => 'from-amber-400 to-amber-500'],
        ];
        $chartMax = max(array_column($chartItems, 'value'));

        return view('dashboard', compact('stats', 'recentOrders', 'recentUsers', 'recentNotifications', 'chartItems', 'chartMax'));
    }
}
