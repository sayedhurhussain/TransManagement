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

    Route::post('/translations', [
        TranslationController::class,
        'store'
    ]);

    Route::put('/translations/{translation}', [
        TranslationController::class,
        'update'
    ]);

    Route::get('/translations/{translation}', [
        TranslationController::class,
        'show'
    ]);

    Route::get('/translations/search', [
        TranslationController::class,
        'search'
    ]);

    Route::get('/export/{locale}', [
        TranslationController::class,
        'export'
    ]);

    Route::post('/auth/logout', [
        AuthController::class,
        'logout'
    ]);
});
