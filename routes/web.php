<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminInscriptionController;
Route::get('/', function () {
    return view('home');
});

Route::get('/about', fn () => view('about'));
Route::get('/programs', fn () => view('programs'));
Route::get('/contact', fn () => view('contact'));

// Inscription
Route::get('/inscription', [InscriptionController::class, 'create'])
    ->name('inscription.create');

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->name('inscription.store');

    Route::get('/admin/inscriptions', [AdminInscriptionController::class, 'index'])
    ->name('admin.inscriptions');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admin.dashboard');
