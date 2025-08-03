<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaisonController;
use App\Http\Controllers\HabitantController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\ProprietaireController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('quartier', QuartierController::class);
Route::resource('proprietaire', ProprietaireController::class);
Route::resource('maisons', MaisonController::class);
Route::resource('habitants', HabitantController::class)->except(['edit', 'update']);
//Route::get('/habitants/search', [HabitantController::class, 'search'])->name('habitants.search');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
