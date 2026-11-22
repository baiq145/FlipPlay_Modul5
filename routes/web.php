<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'FlipPlay',
        'message' => 'FlipPlay REST API Modul 4 aktif.',
        'api' => '/api/media',
    ]);
});
