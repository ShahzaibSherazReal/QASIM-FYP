<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Requests\Shop\ApplyCouponRequest;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    private const SESSION_COUPON_CODE = 'cart_coupon_code';
    private const SESSION_CART_ITEMS = 'cart_items';

    public function index(Request $request): View
    {
        $items = $this->getCartLines($request);

        $subtotal = $items->sum(fn ($line) => (float) $line->product->price * $line->quantity);

        $coupon = $this->resolveCoupon($request, $subtotal);
        $discount = $coupon ? $this->calculateDiscount($coupon, $subtotal) : 0;
        $totalAfterDiscount = max(0, $subtotal - $discount);

        return view('shop.cart.index', compact('items', 'subtotal', 'coupon', 'discount', 'totalAfterDiscount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;

        if ($qty > $product->stock) {
            return back()->withErrors(['quantity' => __('Not enough stock available.')]);
        }

        if ($request->user()) {
            $line = Cart::query()->firstOrNew([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ]);

            $newQty = ($line->exists ? $line->quantity : 0) + $qty;
            if ($newQty > $product->stock) {
                return back()->withErrors(['quantity' => __('Not enough stock available.')]);
            }

            $line->quantity = $newQty;
            $line->save();
        } else {
            $sessionItems = $request->session()->get(self::SESSION_CART_ITEMS, []);
            $currentQty = (int) ($sessionItems[$product->id] ?? 0);
            $newQty = $currentQty + $qty;

            if ($newQty > $product->stock) {
                return back()->withErrors(['quantity' => __('Not enough stock available.')]);
            }

            $sessionItems[$product->id] = $newQty;
            $request->session()->put(self::SESSION_CART_ITEMS, $sessionItems);
        }

        return redirect()->route('cart.index')->with('status', __('Cart updated.'));
    }

    public function applyCoupon(ApplyCouponRequest $request): RedirectResponse
    {
        $code = strtoupper(trim($request->string('code')->toString()));
        $request->session()->put(self::SESSION_COUPON_CODE, $code);

        return redirect()->route('cart.index')->with('status', __('Coupon applied.'));
    }

    public function removeCoupon(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_COUPON_CODE);

        return redirect()->route('cart.index')->with('status', __('Coupon removed.'));
    }

    public function update(UpdateCartItemRequest $request, string $line): RedirectResponse
    {
        $quantity = $request->integer('quantity');
        if ($request->user()) {
            $cart = Cart::query()->with('product')->findOrFail((int) $line);
            $this->authorizeCart($request, $cart);

            if ($quantity > $cart->product->stock) {
                return back()->withErrors(['quantity' => __('Not enough stock available.')]);
            }

            if ($quantity === 0) {
                $cart->delete();

                return redirect()->route('cart.index')->with('status', __('Item removed.'));
            }

            $cart->update(['quantity' => $quantity]);
        } else {
            $product = Product::query()->findOrFail((int) $line);
            $sessionItems = $request->session()->get(self::SESSION_CART_ITEMS, []);

            if (! array_key_exists($product->id, $sessionItems)) {
                return redirect()->route('cart.index');
            }

            if ($quantity > $product->stock) {
                return back()->withErrors(['quantity' => __('Not enough stock available.')]);
            }

            if ($quantity === 0) {
                unset($sessionItems[$product->id]);
                $request->session()->put(self::SESSION_CART_ITEMS, $sessionItems);

                return redirect()->route('cart.index')->with('status', __('Item removed.'));
            }

            $sessionItems[$product->id] = $quantity;
            $request->session()->put(self::SESSION_CART_ITEMS, $sessionItems);
        }

        return redirect()->route('cart.index')->with('status', __('Cart updated.'));
    }

    public function destroy(Request $request, string $line): RedirectResponse
    {
        if ($request->user()) {
            $cart = Cart::query()->findOrFail((int) $line);
            $this->authorizeCart($request, $cart);
            $cart->delete();
        } else {
            $sessionItems = $request->session()->get(self::SESSION_CART_ITEMS, []);
            unset($sessionItems[(int) $line]);
            $request->session()->put(self::SESSION_CART_ITEMS, $sessionItems);
        }

        return redirect()->route('cart.index')->with('status', __('Item removed.'));
    }

    private function authorizeCart(Request $request, Cart $cart): void
    {
        abort_unless($cart->user_id === $request->user()->id, 403);
    }

    private function resolveCoupon(Request $request, float $subtotal): ?Coupon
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
            $request->session()->forget(self::SESSION_COUPON_CODE);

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

    private function getCartLines(Request $request): Collection
    {
        if ($request->user()) {
            return Cart::query()
                ->where('user_id', $request->user()->id)
                ->with('product.category')
                ->get()
                ->filter(fn (Cart $line) => $line->product !== null);
        }

        $sessionItems = $request->session()->get(self::SESSION_CART_ITEMS, []);
        if (! is_array($sessionItems) || empty($sessionItems)) {
            return collect();
        }

        $products = Product::query()
            ->with('category')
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
                    'id' => (int) $productId,
                    'product_id' => (int) $productId,
                    'quantity' => (int) $qty,
                    'product' => $product,
                ];
            })
            ->filter()
            ->values();
    }
}
