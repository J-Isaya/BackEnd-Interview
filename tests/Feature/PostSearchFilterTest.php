<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_paginated_results(): void
    {
        Post::factory()->count(20)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?per_page=5');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'current_page',
                'last_page',
                'per_page',
                'total',
            ]);

        $this->assertCount(5, $response->json('data'));
    }

    public function test_search_by_keyword_in_title(): void
    {
        Post::factory()->create(['title' => 'Laravel Tips and Tricks']);
        Post::factory()->create(['title' => 'React Components']);
        Post::factory()->create(['title' => 'Advanced Laravel Patterns']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?q=Laravel');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_search_by_keyword_in_body(): void
    {
        Post::factory()->create(['title' => 'Post One', 'body' => 'Discusses database optimization']);
        Post::factory()->create(['title' => 'Post Two', 'body' => 'About UI design']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?q=database');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_filter_by_status(): void
    {
        Post::factory()->count(3)->create(['status' => 'published']);
        Post::factory()->count(2)->create(['status' => 'draft']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?status=draft');

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_filter_by_user_id(): void
    {
        $author = User::factory()->create();
        Post::factory()->count(4)->create(['user_id' => $author->id]);
        Post::factory()->count(2)->create();

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson("/api/posts/search?user_id={$author->id}");

        $response->assertOk();
        $this->assertCount(4, $response->json('data'));
    }

    public function test_filter_by_date_range(): void
    {
        Post::factory()->create(['created_at' => '2024-01-15']);
        Post::factory()->create(['created_at' => '2024-03-10']);
        Post::factory()->create(['created_at' => '2024-06-20']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?from=2024-02-01&to=2024-04-01');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_sort_by_title_ascending(): void
    {
        Post::factory()->create(['title' => 'Zebra']);
        Post::factory()->create(['title' => 'Apple']);
        Post::factory()->create(['title' => 'Mango']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?sort=title&direction=asc');

        $response->assertOk();

        $titles = collect($response->json('data'))->pluck('title')->toArray();
        $this->assertEquals(['Apple', 'Mango', 'Zebra'], $titles);
    }

    public function test_sort_by_created_at_descending_by_default(): void
    {
        Post::factory()->create(['title' => 'Old', 'created_at' => '2024-01-01']);
        Post::factory()->create(['title' => 'New', 'created_at' => '2024-06-01']);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search');

        $response->assertOk();

        $titles = collect($response->json('data'))->pluck('title')->toArray();
        $this->assertEquals('New', $titles[0]);
    }

    public function test_combined_filters(): void
    {
        $author = User::factory()->create();

        Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Laravel Queues',
            'status' => 'published',
        ]);
        Post::factory()->create([
            'user_id' => $author->id,
            'title' => 'Laravel Events',
            'status' => 'draft',
        ]);
        Post::factory()->create([
            'title' => 'Laravel Basics',
            'status' => 'published',
        ]);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson("/api/posts/search?q=Laravel&status=published&user_id={$author->id}");

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Laravel Queues', $response->json('data.0.title'));
    }

    public function test_invalid_sort_field_falls_back_to_default(): void
    {
        Post::factory()->count(3)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?sort=hacked_field');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_per_page_is_capped_at_100(): void
    {
        Post::factory()->count(5)->create();
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search?per_page=999');

        $response->assertOk();
        $this->assertEquals(100, $response->json('per_page'));
    }

    public function test_search_excludes_soft_deleted_posts(): void
    {
        Post::factory()->count(3)->create();
        Post::factory()->count(2)->create(['deleted_at' => now()]);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/search');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }
}
