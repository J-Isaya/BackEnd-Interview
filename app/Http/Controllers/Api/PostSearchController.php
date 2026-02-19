<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $posts = Post::with('user')->latest()->get();

        return response()->json([
            'data' => $posts,
        ]);
    }
}
