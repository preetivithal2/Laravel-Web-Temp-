<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get(url: '/', action: function(): View {
    return view(view: 'welcome');
});

Route::get('/index', [UserController::class, 'index'])->name('home');
Route::get('/about', [UserController::class, 'about'])->name('about');
Route::get('/services', [UserController::class, 'services'])->name('services');
Route::get('/work', [UserController::class, 'work'])->name('work');
Route::get('/contact', [UserController::class, 'contact'])->name('contact');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
     'verified'])->get('/dashboard', function(): View {
    return view('dashboard');
})->name(name: 'dashboard');