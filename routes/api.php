<?php

use App\Http\Controllers\BerlesController;
use Illuminate\Support\Facades\Route;

Route::get('/berlesek', [BerlesController::class, 'index']);
Route::get('/berlesek/{id}', [BerlesController::class, 'show']);
Route::post('/berlesek', [BerlesController::class, 'store']);
Route::delete('/berlesek/{id}', [BerlesController::class, 'destroy']);
