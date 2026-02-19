<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderNPlusOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_index_returns_all_orders_with_relations(): void
    {
        $user = User::factory()->create();
        $products = Product::factory()->count(3)->create();

        $orders = Order::factory()->count(3)->create(['user_id' => $user->id]);

        foreach ($orders as $order) {
            foreach ($products as $product) {
                OrderItem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ]);
            }
        }

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/orders');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'status',
                        'total',
                        'user' => ['id', 'name', 'email'],
                        'items' => [
                            '*' => [
                                'id',
                                'quantity',
                                'price',
                                'product' => ['id', 'name', 'price'],
                            ],
                        ],
                    ],
                ],
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_orders_index_uses_eager_loading(): void
    {
        $user = User::factory()->create();
        $products = Product::factory()->count(3)->create();

        $orders = Order::factory()->count(5)->create(['user_id' => $user->id]);

        foreach ($orders as $order) {
            foreach ($products as $product) {
                OrderItem::factory()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ]);
            }
        }

        Sanctum::actingAs($user);

        $queryCount = 0;
        DB::listen(function () use (&$queryCount) {
            $queryCount++;
        });

        $response = $this->getJson('/api/orders');

        $response->assertOk();

        // With eager loading: 1 for orders + 1 for users + 1 for items + 1 for products = 4 queries
        // Without eager loading (N+1): 1 + N(users) + N(items) + N*M(products) queries
        // We allow some wiggle room for framework overhead, but N+1 would be 20+ queries
        $this->assertLessThanOrEqual(10, $queryCount,
            "Expected eager loading to keep query count low, but {$queryCount} queries were executed. " .
            "This likely indicates an N+1 query problem."
        );
    }

    public function test_single_order_returns_with_relations(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $order = Order::factory()->create(['user_id' => $user->id]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => $product->price,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/orders/{$order->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user',
                    'items' => [
                        '*' => [
                            'product',
                        ],
                    ],
                ],
            ]);
    }

    public function test_single_order_uses_eager_loading(): void
    {
        $user = User::factory()->create();
        $products = Product::factory()->count(5)->create();

        $order = Order::factory()->create(['user_id' => $user->id]);
        foreach ($products as $product) {
            OrderItem::factory()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
            ]);
        }

        Sanctum::actingAs($user);

        $queryCount = 0;
        DB::listen(function () use (&$queryCount) {
            $queryCount++;
        });

        $response = $this->getJson("/api/orders/{$order->id}");

        $response->assertOk();

        $this->assertLessThanOrEqual(8, $queryCount,
            "Expected eager loading for single order, but {$queryCount} queries were executed."
        );
    }

    public function test_orders_index_returns_correct_item_count(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $order = Order::factory()->create(['user_id' => $user->id]);
        OrderItem::factory()->count(4)->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/orders');

        $response->assertOk();
        $this->assertCount(4, $response->json('data.0.items'));
    }
}
