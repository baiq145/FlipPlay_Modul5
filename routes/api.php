
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreatorController;

// Route Modul 4
Route::apiResource('media', MediaController::class);

Route::apiResource('members', MemberController::class)
    ->only(['index', 'show']);

Route::post('members/{member}/collection/{media}', [MemberController::class, 'attachMedia']);

Route::delete('members/{member}/collection/{media}', [MemberController::class, 'detachMedia']);

// Route Modul 5 - Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Route Modul 5 - RBAC Creator Studio
Route::middleware(['auth:api', 'role:creator'])->group(function () {
    Route::get('/creator/dashboard', [CreatorController::class, 'dashboard']);
    Route::post('/creator/upload', [CreatorController::class, 'upload']);
});