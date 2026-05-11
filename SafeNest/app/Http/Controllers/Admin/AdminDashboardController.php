<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FraudLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'products' => Product::query()->count(),
            'orders' => Order::query()->count(),
            'revenue' => Order::query()->sum('total'),
        ];

        $recentOrders = Order::query()->with('user')->latest()->take(8)->get();
        $fraudAlerts = FraudLog::query()->whereIn('severity', ['high', 'critical'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'fraudAlerts'));
    }
}
