<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\controllerMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [controllerMiddleware::class, 'home'])->name('home');
Route::get('/login', [controllerMiddleware::class, 'login'])->name('login');
Route::post('/profil', [controllerMiddleware::class, 'profil'])->name('profil')->middleware('checkAuth');
