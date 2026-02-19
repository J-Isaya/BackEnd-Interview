<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::with('user')->withTrashed()->latest()->get();

        return response()->json([
            'data' => $posts,
        ]);
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->forceDelete();

        return response()->json([
            'message' => 'Post permanently deleted',
        ]);
    }

    public function featureToggle(Post $post): JsonResponse
    {
        $post->update([
            'status' => $post->status === 'featured' ? 'published' : 'featured',
        ]);

        return response()->json([
            'message' => 'Post status updated',
            'data' => $post->fresh(),
        ]);
    }
}
