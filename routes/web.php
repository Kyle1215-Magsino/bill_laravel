<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bill', [App\Http\Controllers\BillController::class, 'compute']);
