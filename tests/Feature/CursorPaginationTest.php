<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CursorPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_returns_paginated_results(): void
    {
        Product::factory()->count(25)->create();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'path',
                'per_page',
                'next_cursor',
                'next_page_url',
                'prev_cursor',
                'prev_page_url',
            ]);

        $this->assertCount(10, $response->json('data'));
    }

    public function test_can_navigate_to_next_page_with_cursor(): void
    {
        Product::factory()->count(25)->create();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $firstPage = $this->getJson('/api/products');
        $firstPage->assertOk();

        $nextCursor = $firstPage->json('next_cursor');
        $this->assertNotNull($nextCursor);

        $secondPage = $this->getJson('/api/products?cursor=' . $nextCursor);
        $secondPage->assertOk();

        $firstIds = collect($firstPage->json('data'))->pluck('id')->toArray();
        $secondIds = collect($secondPage->json('data'))->pluck('id')->toArray();

        $this->assertEmpty(array_intersect($firstIds, $secondIds));
    }

    public function test_products_are_ordered_by_id(): void
    {
        Product::factory()->count(15)->create();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/products');
        $response->assertOk();

        $ids = collect($response->json('data'))->pluck('id')->toArray();
        $sorted = $ids;
        sort($sorted);

        $this->assertEquals($sorted, $ids);
    }

    public function test_last_page_has_no_next_cursor(): void
    {
        Product::factory()->count(5)->create();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/products');
        $response->assertOk();

        $this->assertNull($response->json('next_cursor'));
    }

    public function test_empty_products_returns_empty_data(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/products');
        $response->assertOk();

        $this->assertCount(0, $response->json('data'));
    }

    public function test_single_product_can_be_retrieved(): void
    {
        $product = Product::factory()->create(['name' => 'Test Widget']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertOk()
            ->assertJsonPath('data.name', 'Test Widget');
    }

    public function test_unauthenticated_user_cannot_access_products(): void
    {
        $response = $this->getJson('/api/products');
        $response->assertUnauthorized();
    }
}
