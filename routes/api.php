<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\EsemenyController;
use app\Http\Controllers\KategoriaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/esemenyek', [EsemenyController::class, 'index']);
Route::put('/esemeny', [EsemenyController::class, 'noveles']);
Route::get('/kategoriak', [KategoriaController::class, 'index']);
Route::delete('/esemenyek/{id}', [EsemenyController::class], 'delete');