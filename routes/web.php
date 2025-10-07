<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

Route::get('/daftar', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);
Route::get('/daftar-tamu', [DataController::class, 'daftar']);




