<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CreatorController extends Controller
{
    // Dashboard Creator
    public function dashboard()
    {
        return response()->json([
            'success' => true,
            'message' => 'Selamat datang di Creator Studio',
            'features' => [
                'Kelola konten',
                'Upload media',
                'Lihat koleksi',
            ],
        ]);
    }

    // Upload Media
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'genre' => 'nullable|string',
            'description' => 'nullable|string',
            'release_year' => 'nullable|integer',
            'file' => 'required|file|max:20480',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $filePath = $request->file('file')->store('media', 'public');

        $media = Media::create([
            'title' => $request->title,
            'type' => $request->type,
            'genre' => $request->genre,
            'description' => $request->description,
            'release_year' => $request->release_year,
            'file_path' => $filePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil diupload',
            'data' => $media,
        ], 201);
    }
}
