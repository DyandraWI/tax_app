<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaxController;

Route::get('/calculate', [TaxController::class, 'index']);
Route::post('/calculate', [TaxController::class, 'calculate'])
    ->middleware('check.income');