<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $monthly = Cache::remember('admin:analytics:monthly', now()->addMinutes(5), fn () => Order::query()
            ->selectRaw("strftime('%Y-%m', placed_at) as month, SUM(total) as revenue, COUNT(*) as orders")
            ->whereNotNull('placed_at')
            ->groupBy('month')
            ->orderBy('month')
            ->get());

        $topProducts = Cache::remember('admin:analytics:top_products', now()->addMinutes(5), fn () => OrderItem::query()
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id')
            ->orderByDesc('qty')
            ->with('product')
            ->take(8)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->product?->name ?? ('#'.$row->product_id),
                'qty' => (int) $row->qty,
            ]));

        $revenueTotal = (float) Cache::remember('admin:analytics:revenue_total', now()->addMinutes(5), fn () => Order::query()->sum('total'));
        $ordersTotal = (int) Cache::remember('admin:analytics:orders_total', now()->addMinutes(5), fn () => Order::query()->count());
        $productsTotal = (int) Cache::remember('admin:analytics:products_total', now()->addMinutes(5), fn () => Product::query()->count());

        return view('admin.analytics', compact('monthly', 'topProducts', 'revenueTotal', 'ordersTotal', 'productsTotal'));
    }
}

