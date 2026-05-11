<?php

namespace Tests\Feature\Shop;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_to_cart_and_checkout_successfully(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'is_active' => true,
            'stock' => 25,
            'price' => 100,
        ]);

        $this->actingAs($user)
            ->post(route('cart.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'line1' => 'Street 1',
                'line2' => null,
                'city' => 'Lahore',
                'region' => 'Punjab',
                'postal_code' => '54000',
                'country' => 'PK',
                'payment_method' => 'cod',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('payments', 1);

        $order = Order::query()->firstOrFail();
        $this->assertEquals($user->id, $order->user_id);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'cod',
        ]);
    }

    public function test_checkout_rejects_empty_cart(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'line1' => 'Street 1',
                'city' => 'Karachi',
                'postal_code' => '74000',
                'country' => 'PK',
                'payment_method' => 'card',
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseMissing('orders', ['user_id' => $user->id]);
    }
}
