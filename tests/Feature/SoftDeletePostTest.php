<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SoftDeletePostTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_post(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', [
            'title' => 'My First Post',
            'body' => 'This is the post body.',
            'status' => 'published',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'My First Post')
            ->assertJsonPath('message', 'Post created successfully');

        $this->assertDatabaseHas('posts', [
            'title' => 'My First Post',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_list_posts(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(3)->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_soft_deleted_posts_are_excluded_from_listing(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(3)->create(['user_id' => $user->id]);
        Post::factory()->count(2)->create([
            'user_id' => $user->id,
            'deleted_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_user_can_delete_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Post deleted successfully']);

        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    public function test_deleted_post_is_not_accessible_via_show(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/posts/{$post->id}");

        $response = $this->getJson("/api/posts/{$post->id}");

        $response->assertNotFound();
    }

    public function test_user_can_restore_a_deleted_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'deleted_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/posts/{$post->id}/restore");

        $response->assertOk()
            ->assertJson(['message' => 'Post restored successfully']);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'deleted_at' => null,
        ]);
    }

    public function test_restored_post_appears_in_listing(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'deleted_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $this->postJson("/api/posts/{$post->id}/restore");

        $response = $this->getJson('/api/posts');

        $response->assertOk();

        $ids = collect($response->json('data'))->pluck('id')->toArray();
        $this->assertContains($post->id, $ids);
    }

    public function test_user_can_view_trashed_posts(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(2)->create(['user_id' => $user->id]);
        Post::factory()->count(3)->create([
            'user_id' => $user->id,
            'deleted_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/posts/trashed/list');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_restoring_non_deleted_post_returns_404(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/posts/{$post->id}/restore");

        $response->assertNotFound();
    }
}
