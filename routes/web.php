<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoController;

// Landing page
Route::get('/', function () {
    return view('home');
});

// CRUD videojuegos
Route::resource('videojuegos', VideojuegoController::class);
