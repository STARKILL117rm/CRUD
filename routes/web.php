<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UsuarioController::class, 'vista'])->name('usuarios.vista');

// Rutas principales usadas por index.blade.php
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
Route::patch('/usuarios/{usuario}/toggle-confirmado', [UsuarioController::class, 'toggleConfirmado'])
    ->name('usuarios.toggleConfirmado');

// Compatibilidad con tus rutas previas /api/usuarios e importación
Route::prefix('api/usuarios')->group(function () {
    Route::get('/', [UsuarioController::class, 'index']);
    Route::post('/', [UsuarioController::class, 'store']);
    Route::put('/{id}', [UsuarioController::class, 'update']);
    Route::patch('/{usuario}/confirmar', [UsuarioController::class, 'toggleConfirmado']);
    Route::delete('/{id}', [UsuarioController::class, 'destroy']);
    Route::post('/importar', [UsuarioController::class, 'importar']);
});