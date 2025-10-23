<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Ruta principal - Muestra el formulario de login
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// Ruta para procesar el login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Ruta para cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ruta del dashboard - CORREGIDA para usar auth.dashboard
Route::get('/dashboard', function () {
    return view('auth.dashboard'); // ← Así encuentra tu archivo actual
})->name('dashboard');