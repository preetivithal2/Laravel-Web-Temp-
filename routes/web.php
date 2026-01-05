<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;



Route::get('/index', [UserController::class, 'index']);
Route::get('/about', [UserController::class, 'about'])->name('about');
Route::get('/services', [UserController::class, 'services'])->name('services');
Route::get('/work', [UserController::class, 'work'])->name('work');
Route::get('/contact', [UserController::class, 'contact'])->name('contact');