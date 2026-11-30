<?php

use App\Http\Controllers\AggregateDataController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::post('/data/store', [AggregateDataController::class, 'store'])->name('data.store');
