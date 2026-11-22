<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::apiResource('media', MediaController::class);
Route::apiResource('members', MemberController::class)->only(['index', 'show']);

// Custom action di luar CRUD standar: attach/detach koleksi media.
Route::post('members/{member}/collection/{media}', [MemberController::class, 'attachMedia']);
Route::delete('members/{member}/collection/{media}', [MemberController::class, 'detachMedia']);
