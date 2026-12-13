<?php

use App\Http\Middleware\AuthenticateApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/playlists', function (Request $request) {
    return $request->user()->playlists()->with('tracks')->get();
})->middleware(AuthenticateApiKey::class)->name('api.playlists.index');
