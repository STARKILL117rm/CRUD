<?php

use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas públicas de autenticación
Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren haber iniciado sesión con Google)
Route::middleware('auth')->group(function () {
    Route::get('/', [UsuarioController::class, 'vista']);

    Route::get('/api/usuarios', [UsuarioController::class, 'index']);
    Route::post('/api/usuarios', [UsuarioController::class, 'store']);
    Route::put('/api/usuarios/{id}', [UsuarioController::class, 'update']);
    Route::patch('/api/usuarios/{id}/confirmar', [UsuarioController::class, 'toggleConfirmado']);
    Route::delete('/api/usuarios/{id}', [UsuarioController::class, 'destroy']);
    Route::post('/api/usuarios/importar', [UsuarioController::class, 'importar']);
});