<?php

use App\Http\Controllers\OilCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OilCheckController::class, 'show'])->name('form');
Route::post('/check', [OilCheckController::class, 'check'])->name('check');
Route::get('/result/{oilCheck}', [OilCheckController::class, 'result'])->name('result');
