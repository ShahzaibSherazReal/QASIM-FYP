<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        $slug = $user->role?->slug;

        return match ($slug) {
            Role::ADMIN => redirect()->route('admin.dashboard'),
            Role::SUPPORT => redirect()->route('support.dashboard'),
            Role::CONSULTANT => redirect()->route('consultant.dashboard'),
            default => $this->customerDashboard($user),
        };
    }

    private function customerDashboard($user): View
    {
        $recentOrders = Order::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $cartCount = $user->cartItems()->count();

        return view('dashboard', compact('recentOrders', 'cartCount'));
    }
}
