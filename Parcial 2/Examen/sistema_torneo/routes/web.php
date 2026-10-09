<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

// 1. Consulta pública de torneos (Página de inicio)
Route::get('/', [PlayerController::class, 'index'])->name('tournaments.index');
Route::get('/tournaments/{tournament}', [PlayerController::class, 'show'])->name('tournaments.show');

// 2. Redirección del dashboard por defecto hacia la cartelera de torneos
Route::get('/dashboard', function () {
    return redirect()->route('tournaments.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Rutas autenticadas (Requieren inicio de sesión)
Route::middleware('auth')->group(function () {
    // Gestión del perfil de usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas exclusivas para acciones del Jugador
    Route::post('/tournaments/{tournament}/enroll', [PlayerController::class, 'enroll'])->name('tournaments.enroll');
    Route::get('/my-tournaments', [PlayerController::class, 'myTournaments'])->name('tournaments.my');
    Route::delete('/tournaments/{tournament}/cancel', [PlayerController::class, 'cancelEnrollment'])->name('tournaments.cancel');

    // Rutas protegidas exclusivamente para Administradores
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('tournaments', TournamentController::class);
        Route::delete('/tournaments/{tournament}/users/{user}', [PlayerController::class, 'removeUser'])->name('tournaments.removeUser');
    });
});

require __DIR__.'/auth.php';
