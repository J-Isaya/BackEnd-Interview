<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RBACTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_posts_listing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Post::factory()->count(3)->create();

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/admin/posts');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_regular_user_cannot_access_admin_posts(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/admin/posts');

        $response->assertForbidden();
    }

    public function test_editor_cannot_access_admin_routes(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        Sanctum::actingAs($editor);

        $response = $this->getJson('/api/admin/posts');

        $response->assertForbidden();
    }

    public function test_admin_can_force_delete_a_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $post = Post::factory()->create();
        Sanctum::actingAs($admin);

        $response = $this->deleteJson("/api/admin/posts/{$post->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Post permanently deleted']);

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_feature_a_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $post = Post::factory()->create(['status' => 'published']);
        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/posts/{$post->id}/feature");

        $response->assertOk()
            ->assertJsonPath('data.status', 'featured');
    }

    public function test_admin_can_unfeature_a_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $post = Post::factory()->create(['status' => 'featured']);
        Sanctum::actingAs($admin);

        $response = $this->postJson("/api/admin/posts/{$post->id}/feature");

        $response->assertOk()
            ->assertJsonPath('data.status', 'published');
    }

    public function test_admin_listing_includes_soft_deleted_posts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Post::factory()->count(2)->create();
        Post::factory()->count(1)->create(['deleted_at' => now()]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/admin/posts');

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_editor_can_create_posts(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        Sanctum::actingAs($editor);

        $response = $this->postJson('/api/posts', [
            'title' => 'Editor Post',
            'body' => 'Written by an editor',
        ]);

        $response->assertCreated();
    }

    public function test_regular_user_cannot_create_posts(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts', [
            'title' => 'User Post',
            'body' => 'Should not be allowed',
        ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_their_own_post(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $post = Post::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertOk();
    }

    public function test_user_cannot_delete_another_users_post(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $other = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $other->id]);
        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertForbidden();
    }

    public function test_admin_can_delete_any_post(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $other->id]);
        Sanctum::actingAs($admin);

        $response = $this->deleteJson("/api/posts/{$post->id}");

        $response->assertOk();
    }
}
