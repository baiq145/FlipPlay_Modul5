<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query()->with('members');

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->string('title') . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        return MediaResource::collection($query->latest()->get());
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Media $medium): MediaResource
    {
        $medium->load('members');

        return new MediaResource($medium);
    }

    public function update(
        UpdateMediaRequest $request,
        Media $medium
    ): MediaResource {
        $medium->update($request->validated());
        $medium->load('members');

        return new MediaResource($medium);
    }

    public function destroy(Media $medium): JsonResponse
    {
        $medium->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus.',
        ], 200);
    }
} 