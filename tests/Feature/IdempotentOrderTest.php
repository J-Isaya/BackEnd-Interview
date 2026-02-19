<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IdempotentOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_order(): void
    {
        $product = Product::factory()->create(['price' => 50.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Order created successfully')
            ->assertJsonStructure([
                'data' => ['id', 'status', 'total', 'items'],
            ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 100.00,
        ]);
    }

    public function test_duplicate_request_with_idempotency_key_returns_same_order(): void
    {
        $product = Product::factory()->create(['price' => 30.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $firstResponse = $this->withHeaders([
            'Idempotency-Key' => 'unique-key-123',
        ])->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $firstResponse->assertCreated();
        $firstOrderId = $firstResponse->json('data.id');

        $secondResponse = $this->withHeaders([
            'Idempotency-Key' => 'unique-key-123',
        ])->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $secondResponse->assertOk()
            ->assertJsonPath('data.id', $firstOrderId)
            ->assertJsonPath('message', 'Order already exists');

        $this->assertEquals(1, Order::where('idempotency_key', 'unique-key-123')->count());
    }

    public function test_different_idempotency_keys_create_separate_orders(): void
    {
        $product = Product::factory()->create(['price' => 10.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $first = $this->withHeaders([
            'Idempotency-Key' => 'key-aaa',
        ])->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $second = $this->withHeaders([
            'Idempotency-Key' => 'key-bbb',
        ])->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $first->assertCreated();
        $second->assertCreated();

        $this->assertNotEquals(
            $first->json('data.id'),
            $second->json('data.id'),
        );
    }

    public function test_order_without_idempotency_key_always_creates(): void
    {
        $product = Product::factory()->create(['price' => 10.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $first = $this->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $second = $this->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $first->assertCreated();
        $second->assertCreated();

        $this->assertNotEquals(
            $first->json('data.id'),
            $second->json('data.id'),
        );
    }

    public function test_order_calculates_total_correctly(): void
    {
        $product1 = Product::factory()->create(['price' => 25.00]);
        $product2 = Product::factory()->create(['price' => 15.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 2],
                ['product_id' => $product2->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 95.00,
        ]);
    }

    public function test_order_requires_items(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('items');
    }

    public function test_order_validates_product_exists(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => 99999, 'quantity' => 1],
            ],
        ]);

        $response->assertUnprocessable();
    }

    public function test_order_items_are_stored(): void
    {
        $product = Product::factory()->create(['price' => 20.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
    }

    public function test_unauthenticated_user_cannot_create_order(): void
    {
        $response = $this->postJson('/api/orders', [
            'items' => [['product_id' => 1, 'quantity' => 1]],
        ]);

        $response->assertUnauthorized();
    }
}
