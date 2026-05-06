<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkstrakurikulerController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('ekstrakurikulers', EkstrakurikulerController::class);

