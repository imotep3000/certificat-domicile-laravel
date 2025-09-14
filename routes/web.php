<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\MaisonController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\HabitantController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\ProprietaireController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/habitant/{id}/download', [MailController::class, 'downloads'])->name('habitants.download');
Route::resource('quartier', QuartierController::class);
Route::resource('proprietaire', ProprietaireController::class);
Route::resource('maisons', MaisonController::class);
Route::resource('habitants', HabitantController::class)->except(['edit', 'show']);
//Route::get('/habitants/search', [HabitantController::class, 'search'])->name('habitants.search');

Route::get('/cinetpay/paiement', [PaiementController::class, 'paiement'])->name('cinetpay.paiement');
Route::post('/cinetpay/payer', [PaiementController::class, 'payer'])->name('cinetpay.payer');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


