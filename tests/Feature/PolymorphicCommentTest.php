<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PolymorphicCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_comment_on_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/posts/{$post->id}/comments", [
            'body' => 'Great post!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Comment added successfully')
            ->assertJsonPath('data.body', 'Great post!');

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
            'body' => 'Great post!',
        ]);
    }

    public function test_user_can_comment_on_a_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/products/{$product->id}/comments", [
            'body' => 'Nice product!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.body', 'Nice product!');

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'commentable_id' => $product->id,
            'commentable_type' => Product::class,
        ]);
    }

    public function test_can_list_comments_on_a_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        Comment::factory()->count(3)->create([
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/posts/{$post->id}/comments");

        $response->assertOk();
        $this->assertCount(3, $response->json('data'));
    }

    public function test_can_list_comments_on_a_product(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        Comment::factory()->count(2)->create([
            'commentable_id' => $product->id,
            'commentable_type' => Product::class,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson("/api/products/{$product->id}/comments");

        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_post_comments_do_not_include_product_comments(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $product = Product::factory()->create();

        Comment::factory()->count(2)->create([
            'commentable_id' => $post->id,
            'commentable_type' => Post::class,
        ]);
        Comment::factory()->count(3)->create([
            'commentable_id' => $product->id,
            'commentable_type' => Product::class,
        ]);

        Sanctum::actingAs($user);

        $postComments = $this->getJson("/api/posts/{$post->id}/comments");
        $this->assertCount(2, $postComments->json('data'));

        $productComments = $this->getJson("/api/products/{$product->id}/comments");
        $this->assertCount(3, $productComments->json('data'));
    }

    public function test_comment_includes_user_data(): void
    {
        $user = User::factory()->create(['name' => 'Jane']);
        $post = Post::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/posts/{$post->id}/comments", [
            'body' => 'Hello!',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => ['id', 'body', 'user' => ['id', 'name']],
            ])
            ->assertJsonPath('data.user.name', 'Jane');
    }

    public function test_user_can_delete_their_own_comment(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/comments/{$comment->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Comment deleted successfully']);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $author->id]);
        Sanctum::actingAs($other);

        $response = $this->deleteJson("/api/comments/{$comment->id}");

        $response->assertForbidden();
    }

    public function test_comment_body_is_required(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/posts/{$post->id}/comments", []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('body');
    }

    public function test_commenting_on_nonexistent_resource_returns_404(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/posts/99999/comments', [
            'body' => 'Hello!',
        ]);

        $response->assertNotFound();
    }
}
