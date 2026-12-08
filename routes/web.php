<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UsuarioController::class, 'vista']);

Route::get('/api/usuarios', [UsuarioController::class, 'index']);
Route::post('/api/usuarios', [UsuarioController::class, 'store']);
Route::put('/api/usuarios/{id}', [UsuarioController::class, 'update']);
Route::patch('/api/usuarios/{id}/confirmar', [UsuarioController::class, 'toggleConfirmado']);
Route::delete('/api/usuarios/{id}', [UsuarioController::class, 'destroy']);
Route::post('/api/usuarios/importar', [UsuarioController::class, 'importar']);