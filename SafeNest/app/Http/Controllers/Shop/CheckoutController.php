<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\CheckoutRequest;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\FraudLog;
use App\Models\Order;
use App\Models\OrderDiscount;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Role;
use App\Models\RiskAnalysis;
use App\Models\User;
use App\Services\Ai\FraudDetectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const SESSION_COUPON_CODE = 'cart_coupon_code';
    private const SESSION_CART_ITEMS = 'cart_items';

    public function __construct(private readonly FraudDetectionService $fraudDetectionService)
    {
    }

    public function create(Request $request): View
    {
        $items = $this->getCheckoutItems($request);

        abort_if($items->isEmpty(), 404);

        $subtotal = $items->sum(fn ($line) => (float) $line->product->price * $line->quantity);
        $coupon = $this->resolveCoupon(request(), $subtotal);
        $discount = $coupon ? $this->calculateDiscount($coupon, $subtotal) : 0;
        $subtotalAfterDiscount = max(0, $subtotal - $discount);

        return view('shop.checkout', compact('items', 'subtotal', 'coupon', 'discount', 'subtotalAfterDiscount'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $this->resolveCheckoutUser($request);
        $items = $this->getCheckoutItems($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => __('Your cart is empty.')]);
        }

        foreach ($items as $line) {
            if ($line->quantity > $line->product->stock) {
                return redirect()->route('cart.index')->withErrors(['stock' => __('Stock changed for :name.', ['name' => $line->product->name])]);
            }
        }

        $order = DB::transaction(function () use ($request, $user, $items) {
            $address = Address::create([
                'user_id' => $user->id,
                'label' => 'Shipping',
                'line1' => $request->string('line1')->toString(),
                'line2' => $request->input('line2'),
                'city' => $request->string('city')->toString(),
                'region' => $request->input('region'),
                'postal_code' => $request->string('postal_code')->toString(),
                'country' => strtoupper($request->string('country')->toString()),
                'is_default' => ! $user->addresses()->exists(),
            ]);

            $subtotal = 0;
            foreach ($items as $line) {
                $subtotal += (float) $line->product->price * $line->quantity;
            }

            $coupon = $this->resolveCoupon($request, $subtotal);
            $discount = $coupon ? $this->calculateDiscount($coupon, $subtotal) : 0;
            $subtotalAfterDiscount = max(0, $subtotal - $discount);

            $tax = round($subtotalAfterDiscount * 0.08, 2);
            $shipping = $subtotalAfterDiscount >= 150 ? 0 : 12.99;
            $total = $subtotalAfterDiscount + $tax + $shipping;

            $order = Order::create([
                'reference' => 'SN-'.strtoupper(Str::random(10)),
                'user_id' => $user->id,
                'address_id' => $address->id,
                'status' => $request->string('payment_method')->toString() === 'cod' ? 'processing' : 'paid',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'placed_at' => now(),
            ]);

            if ($coupon && $discount > 0) {
                OrderDiscount::create([
                    'order_id' => $order->id,
                    'coupon_id' => $coupon->id,
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => (float) $coupon->value,
                    'amount' => $discount,
                ]);

                Coupon::query()->whereKey($coupon->id)->increment('used_count');
                $request->session()->forget(self::SESSION_COUPON_CODE);
            }

            foreach ($items as $line) {
                $unit = (float) $line->product->price;
                $lineTotal = $unit * $line->quantity;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line->product_id,
                    'quantity' => $line->quantity,
                    'unit_price' => $unit,
                    'line_total' => $lineTotal,
                ]);

                $line->product->decrement('stock', $line->quantity);
            }

            $paymentMethod = $request->string('payment_method')->toString();
            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'status' => $paymentMethod === 'cod' ? 'pending' : 'captured',
                'transaction_ref' => $paymentMethod === 'cod' ? null : 'sim-'.Str::uuid()->toString(),
                'amount' => $total,
                'meta' => ['simulated' => true],
            ]);
            $payment = Payment::query()->where('order_id', $order->id)->latest()->first();

            FraudLog::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'event_type' => 'checkout_completed',
                'severity' => 'info',
                'payload' => ['reference' => $order->reference],
                'ip_address' => $request->ip(),
            ]);

            RiskAnalysis::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'risk_score' => fake()->randomFloat(2, 2, 18),
                'summary' => 'Automated AI risk scan (demo)',
                'metadata' => ['model' => 'safenest-v1'],
            ]);

            if ($payment) {
                $this->fraudDetectionService->evaluateOrder($user, $order, $payment, (string) $request->ip());
            }

            if ($request->user()) {
                Cart::query()->where('user_id', $user->id)->delete();
            } else {
                $request->session()->forget(self::SESSION_CART_ITEMS);
            }

            return $order;
        });

        if ($request->user()) {
            return redirect()->route('orders.show', $order)->with('status', __('Order placed successfully.'));
        }

        return redirect()
            ->route('orders.track', ['reference' => $order->reference])
            ->with('status', __('Order placed successfully. Reference: :ref', ['ref' => $order->reference]));
    }

    private function resolveCoupon($request, float $subtotal): ?Coupon
    {
        $code = $request->session()->get(self::SESSION_COUPON_CODE);
        if (! is_string($code) || $code === '') {
            return null;
        }

        $coupon = Coupon::query()
            ->where('code', $code)
            ->where('is_active', true)
            ->first();

        if (! $coupon) {
            return null;
        }

        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return null;
        }

        if ($coupon->ends_at && $coupon->ends_at->isPast()) {
            return null;
        }

        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return null;
        }

        if ((float) $coupon->min_subtotal > $subtotal) {
            return null;
        }

        return $coupon;
    }

    private function calculateDiscount(Coupon $coupon, float $subtotal): float
    {
        if ($coupon->type === 'fixed') {
            return min((float) $coupon->value, $subtotal);
        }

        $pct = max(0, min(100, (float) $coupon->value));

        return round($subtotal * ($pct / 100), 2);
    }

    private function getCheckoutItems(Request $request): Collection
    {
        if ($request->user()) {
            return Cart::query()
                ->where('user_id', $request->user()->id)
                ->with('product')
                ->get()
                ->filter(fn (Cart $line) => $line->product !== null);
        }

        $sessionItems = $request->session()->get(self::SESSION_CART_ITEMS, []);
        if (! is_array($sessionItems) || empty($sessionItems)) {
            return collect();
        }

        $products = \App\Models\Product::query()
            ->whereIn('id', array_map('intval', array_keys($sessionItems)))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($sessionItems)
            ->map(function ($qty, $productId) use ($products) {
                $product = $products->get((int) $productId);
                if (! $product) {
                    return null;
                }

                return (object) [
                    'product_id' => (int) $productId,
                    'quantity' => (int) $qty,
                    'product' => $product,
                ];
            })
            ->filter()
            ->values();
    }

    private function resolveCheckoutUser(CheckoutRequest $request): User
    {
        if ($request->user()) {
            return $request->user();
        }

        $email = strtolower(trim($request->string('email')->toString()));
        $fullName = trim($request->string('full_name')->toString());
        $customerRoleId = Role::query()->where('slug', Role::CUSTOMER)->value('id');

        $user = User::query()->where('email', $email)->first();
        if ($user) {
            if (! $user->role_id && $customerRoleId) {
                $user->update(['role_id' => $customerRoleId]);
            }

            return $user;
        }

        return User::query()->create([
            'name' => $fullName,
            'email' => $email,
            'password' => Hash::make(Str::random(24)),
            'role_id' => $customerRoleId,
            'email_verified_at' => now(),
        ]);
    }
}
