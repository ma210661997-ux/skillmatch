<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/ofertas', [JobOfferController::class, 'index'])->name('offers.index');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/panel', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/recomendaciones', [RecommendationController::class, 'index'])->name('recommendations.index');

    Route::get('/empresa/ofertas', [JobOfferController::class, 'mine'])->name('offers.mine');
    Route::get('/ofertas/crear', [JobOfferController::class, 'create'])->name('offers.create');
    Route::post('/ofertas', [JobOfferController::class, 'store'])->name('offers.store');
    Route::get('/ofertas/{jobOffer}/editar', [JobOfferController::class, 'edit'])->name('offers.edit');
    Route::put('/ofertas/{jobOffer}', [JobOfferController::class, 'update'])->name('offers.update');
    Route::delete('/ofertas/{jobOffer}', [JobOfferController::class, 'destroy'])->name('offers.destroy');
});

Route::get('/ofertas/{jobOffer}', [JobOfferController::class, 'show'])->name('offers.show');