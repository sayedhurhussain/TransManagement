<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TranslationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('auth')->group(function () {

    Route::post('/register', [
        AuthController::class,
        'register'
    ]);

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);
});

Route::middleware('auth:sanctum')->group(function () {

    // CREATE
    Route::post('/translations', [TranslationController::class, 'store']);

    // UPDATE
    Route::put('/translations/{id}', [TranslationController::class, 'update']);

    // VIEW SINGLE
    Route::get('/translations/{id}', [TranslationController::class, 'show']);

    // SEARCH
    Route::get('/translations', [TranslationController::class, 'search']);

    // EXPORT
    Route::get('/translations/export/{locale}', [TranslationController::class, 'export']);

    // AUTH
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
