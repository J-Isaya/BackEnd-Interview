<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FileUploadRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function store(FileUploadRequest $request): JsonResponse
    {
        $file = $request->file('file');

        $path = $file->store('uploads', 'local');

        $upload = auth()->user()->uploads()->create([
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'data' => $upload,
        ], 201);
    }

    public function index(): JsonResponse
    {
        $uploads = auth()->user()->uploads()->latest()->get();

        return response()->json([
            'data' => $uploads,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $upload = auth()->user()->uploads()->findOrFail($id);

        Storage::disk('local')->delete($upload->path);

        $upload->delete();

        return response()->json([
            'message' => 'File deleted successfully',
        ]);
    }
}
