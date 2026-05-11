<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Models\ReturnRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderManageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with(['user', 'payment'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('reference', 'like', '%'.$q.'%')
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', '%'.$q.'%'));
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product', 'address', 'payment', 'discounts']);
        $returns = ReturnRequest::query()->where('order_id', $order->id)->latest()->get();
        $refunds = Refund::query()->where('order_id', $order->id)->latest()->get();

        return view('admin.orders.show', compact('order', 'returns', 'refunds'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,paid,shipped,delivered'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('status', __('Order status updated.'));
    }

    public function createRefund(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        Refund::create([
            'order_id' => $order->id,
            'amount' => (float) $data['amount'],
            'status' => 'processed',
            'reference' => 'rf-'.Str::uuid()->toString(),
            'meta' => ['simulated' => true],
        ]);

        $order->update(['status' => 'pending']);

        return back()->with('status', __('Refund recorded (simulated).'));
    }

    public function updateReturn(Request $request, ReturnRequest $returnRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:requested,approved,rejected,received,refunded'],
        ]);

        $returnRequest->update(['status' => $data['status']]);

        return back()->with('status', __('Return request updated.'));
    }
}

