<?php

use App\Http\Controllers\FormationsController;
use App\Http\Controllers\IncriptionsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::resource('formations',FormationsController::class);
Route::resource('inscriptions',IncriptionsController::class);
