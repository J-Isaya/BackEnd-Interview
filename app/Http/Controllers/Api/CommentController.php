<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request, string $type, int $id): JsonResponse
    {
        $commentable = $this->resolveCommentable($type, $id);

        if (! $commentable) {
            return response()->json(['message' => 'Resource not found'], 404);
        }

        $comments = $commentable->comments()->with('user')->latest()->get();

        return response()->json([
            'data' => $comments,
        ]);
    }

    public function store(Request $request, string $type, int $id): JsonResponse
    {
        $commentable = $this->resolveCommentable($type, $id);

        if (! $commentable) {
            return response()->json(['message' => 'Resource not found'], 404);
        }

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = $commentable->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment added successfully',
            'data' => $comment,
        ], 201);
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully',
        ]);
    }

    private function resolveCommentable(string $type, int $id)
    {
        return match ($type) {
            'posts' => Post::find($id),
            'products' => Product::find($id),
            default => null,
        };
    }
}
