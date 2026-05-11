<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(): View
    {
        $reference = request()->query('reference');
        $order = null;
        $searched = false;

        if (is_string($reference) && trim($reference) !== '') {
            $searched = true;
            $order = Order::query()
                ->whereRaw('LOWER(reference) = ?', [strtolower(trim($reference))])
                ->with(['items.product', 'payment'])
                ->first();
        }

        return view('shop.orders.track', [
            'order' => $order,
            'searched' => $searched,
        ]);
    }

    public function search(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:64'],
        ]);

        $reference = strtoupper(trim($data['reference']));

        $order = Order::query()
            ->whereRaw('LOWER(reference) = ?', [strtolower($reference)])
            ->with(['items.product', 'payment'])
            ->first();

        if (! $order) {
            return redirect()
                ->route('orders.track')
                ->withErrors(['reference' => __('No order found for this reference number.')])
                ->withInput();
        }

        return view('shop.orders.track', [
            'order' => $order,
            'searched' => true,
        ]);
    }
}
