<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GoalController;
use Illuminate\Support\Facades\Route;


Route::get('/home', function () {
    return view('home'); // On affichera la vue home.blade.php
})->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées par auth :
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('teams', TeamController::class);
    Route::resource('players', PlayerController::class);
    Route::resource('games', GameController::class);
    Route::resource('goals', GoalController::class);
});
