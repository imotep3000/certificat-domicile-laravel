<?php

use App\Http\Controllers\QuartierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('quartier', QuartierController::class);
// Route::get('/quartier', [QuartierController::class, 'index'])->name('quartier');
// Route::get('/quartier/create', [QuartierController::class, 'create'])->name('createQ');
// Route::get('/quartier/create', [QuartierController::class, 'store'])->name('store');
// //Route::get('/quartier', [QuartierController::class, 'update'])->name('maj');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
