<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoachController;

Route::resource('coaches', CoachController::class);

Route::get('/', function () {
    return view('welcome');
});