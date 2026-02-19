<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_products_index_is_cached(): void
    {
        Product::factory()->count(5)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/products')->assertOk();

        $this->assertTrue(
            Cache::has('products:cursor:first'),
            'Products listing should be cached after first request'
        );
    }

    public function test_cached_response_matches_fresh_response(): void
    {
        Product::factory()->count(5)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $first = $this->getJson('/api/products');
        $second = $this->getJson('/api/products');

        $first->assertOk();
        $second->assertOk();

        $this->assertEquals(
            $first->json('data'),
            $second->json('data'),
        );
    }

    public function test_cache_is_invalidated_on_product_create(): void
    {
        Product::factory()->count(3)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/products')->assertOk();
        $this->assertTrue(Cache::has('products:cursor:first'));

        $this->postJson('/api/products', [
            'name' => 'New Product',
            'price' => 29.99,
            'stock' => 10,
        ])->assertCreated();

        $this->assertFalse(
            Cache::has('products:cursor:first'),
            'Cache should be invalidated after creating a product'
        );
    }

    public function test_cache_is_invalidated_on_product_update(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/products')->assertOk();
        $this->assertTrue(Cache::has('products:cursor:first'));

        $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Name',
        ])->assertOk();

        $this->assertFalse(
            Cache::has('products:cursor:first'),
            'Cache should be invalidated after updating a product'
        );
    }

    public function test_cache_is_invalidated_on_product_delete(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/products')->assertOk();
        $this->assertTrue(Cache::has('products:cursor:first'));

        $this->deleteJson("/api/products/{$product->id}")
            ->assertOk();

        $this->assertFalse(
            Cache::has('products:cursor:first'),
            'Cache should be invalidated after deleting a product'
        );
    }

    public function test_new_product_appears_after_cache_invalidation(): void
    {
        Product::factory()->count(3)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $first = $this->getJson('/api/products');
        $this->assertCount(3, $first->json('data'));

        $this->postJson('/api/products', [
            'name' => 'Brand New',
            'price' => 9.99,
            'stock' => 50,
        ])->assertCreated();

        $second = $this->getJson('/api/products');
        $this->assertCount(4, $second->json('data'));
    }
}
