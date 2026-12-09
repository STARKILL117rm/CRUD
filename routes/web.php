<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::resource('usuarios', UsuarioController::class)->except(['index']);