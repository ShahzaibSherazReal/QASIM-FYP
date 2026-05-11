<?php

namespace App\Http\Controllers\Support;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Order;
use Illuminate\View\View;

class SupportDashboardController extends Controller
{
    public function __invoke(): View
    {
        $openTickets = Order::query()
            ->whereIn('status', ['pending', 'processing'])
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        $recentChats = Chat::query()->with(['customer', 'sender'])->latest()->take(12)->get();

        return view('support.dashboard', compact('openTickets', 'recentChats'));
    }
}
