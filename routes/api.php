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

    // SEARCH
    Route::get('/translations/search', [TranslationController::class, 'search']);

    // EXPORT
    Route::get('/translations/export/{locale}', [TranslationController::class, 'export']);

    // VIEW SINGLE
    Route::get('/translations/{id}', [TranslationController::class, 'show']);

    // 4. CREATE
    Route::post('/translations', [TranslationController::class, 'store']);

    // 5. UPDATE
    Route::put('/translations/{id}', [TranslationController::class, 'update']);

    // LOGOUT
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
