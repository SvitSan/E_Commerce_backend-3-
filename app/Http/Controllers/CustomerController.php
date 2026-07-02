<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->withCount('orders')->paginate(10)->withQueryString();
        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'new_customers' => User::where('role', 'customer')->where('created_at', '>=', now()->subDays(30))->count(),
            'total_orders' => Order::whereHas('user', function ($query) {
                $query->where('role', 'customer');
            })->count(),
        ];

        return view('customer', compact('customers', 'stats'));
    }
}
