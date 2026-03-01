<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NosotrosController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nosotros', [NosotrosController::class, 'index'])->name('nosotros');
