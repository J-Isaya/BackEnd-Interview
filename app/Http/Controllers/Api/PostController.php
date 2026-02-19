<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::with('user')->latest()->get();

        return response()->json([
            'data' => $posts,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->user()->isEditor()) {
            return response()->json(['message' => 'Forbidden — editor access required'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'sometimes|in:draft,published,featured',
        ]);

        $post = auth()->user()->posts()->create($validated);

        return response()->json([
            'message' => 'Post created successfully',
            'data' => $post,
        ], 201);
    }

    public function show(Post $post): JsonResponse
    {
        $post->load('user');

        return response()->json([
            'data' => $post,
        ]);
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        if (! $request->user()->isAdmin() && $post->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }

    public function restore(int $id): JsonResponse
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return response()->json([
            'message' => 'Post restored successfully',
            'data' => $post,
        ]);
    }

    public function trashed(): JsonResponse
    {
        $posts = Post::onlyTrashed()->with('user')->latest()->get();

        return response()->json([
            'data' => $posts,
        ]);
    }
}
