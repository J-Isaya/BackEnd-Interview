<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StockManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_purchase_product_with_sufficient_stock(): void
    {
        $product = Product::factory()->create(['stock' => 10, 'price' => 25.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Purchase completed successfully');

        $this->assertEquals(7, $product->fresh()->stock);
    }

    public function test_purchase_fails_when_stock_is_insufficient(): void
    {
        $product = Product::factory()->create(['stock' => 2, 'price' => 25.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5],
            ],
        ]);

        $response->assertStatus(409);
        $this->assertEquals(2, $product->fresh()->stock);
    }

    public function test_purchase_creates_order_with_correct_total(): void
    {
        $product = Product::factory()->create(['stock' => 20, 'price' => 15.50]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4],
            ],
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 62.00,
        ]);
    }

    public function test_purchase_with_multiple_products(): void
    {
        $product1 = Product::factory()->create(['stock' => 10, 'price' => 10.00]);
        $product2 = Product::factory()->create(['stock' => 5, 'price' => 20.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 2],
                ['product_id' => $product2->id, 'quantity' => 1],
            ],
        ]);

        $response->assertCreated();

        $this->assertEquals(8, $product1->fresh()->stock);
        $this->assertEquals(4, $product2->fresh()->stock);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 40.00,
        ]);
    }

    public function test_partial_failure_does_not_decrement_any_stock(): void
    {
        $product1 = Product::factory()->create(['stock' => 10, 'price' => 10.00]);
        $product2 = Product::factory()->create(['stock' => 1, 'price' => 20.00]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 2],
                ['product_id' => $product2->id, 'quantity' => 5],
            ],
        ]);

        $response->assertStatus(409);

        $this->assertEquals(10, $product1->fresh()->stock);
        $this->assertEquals(1, $product2->fresh()->stock);
    }

    public function test_stock_endpoint_returns_current_stock(): void
    {
        $product = Product::factory()->create(['stock' => 42, 'name' => 'Widget']);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson("/api/inventory/{$product->id}");

        $response->assertOk()
            ->assertJsonPath('data.stock', 42)
            ->assertJsonPath('data.name', 'Widget');
    }

    public function test_purchase_validates_items_array(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('items');
    }

    public function test_purchase_validates_quantity(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/inventory/purchase', [
            'items' => [
                ['product_id' => $product->id, 'quantity' => 0],
            ],
        ]);

        $response->assertUnprocessable();
    }
}
