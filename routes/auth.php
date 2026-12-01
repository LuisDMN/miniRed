<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ---------- RUTAS SOLO PARA INVITADOS (no logueados) ----------
// El middleware 'guest' redirige al home si YA estás logueado.
Route::middleware('guest')->group(function () {

    // Mostrar formulario de registro
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // Procesar el registro
    Route::post('/register', [AuthController::class, 'register']);

    // Mostrar formulario de login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Procesar el login
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- RUTAS SOLO PARA AUTENTICADOS ----------
// El middleware 'auth' redirige a /login si NO estás logueado.
Route::middleware('auth')->group(function () {

    // Cerrar sesión (es POST por seguridad: evita logout por un simple enlace)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Ejemplo de página protegida: el "muro" de MiniRed
    Route::get('/inicio', function () {
        return view('inicio');
    })->name('inicio');
});