<?php

namespace App\Http\Controllers;

use App\Http\Resources\MemberResource;
use App\Models\Member;
use App\Models\Media;
use Illuminate\Http\JsonResponse;

class MemberController extends Controller
{
    public function index()
    {
        return MemberResource::collection(Member::with('media')->get());
    }

    public function show(Member $member): MemberResource
    {
        $member->load('media');
        return new MemberResource($member);
    }

    public function attachMedia(Member $member, Media $media): JsonResponse
    {
        if ($member->media()->whereKey($media->id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi member ini.',
            ], 422);
        }

        $member->media()->attach($media->id);
        $member->load('media');

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data' => new MemberResource($member),
        ], 201);
    }

    public function detachMedia(Member $member, Media $media): JsonResponse
    {
        $detached = $member->media()->detach($media->id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'Media tidak ditemukan di koleksi member ini.',
            ], 404);
        }

        $member->load('media');

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.',
            'data' => new MemberResource($member),
        ]);
    }
}
