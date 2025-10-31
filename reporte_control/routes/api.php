<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AuthenticatedUserController;

// Registro de usuario
Route::post('/register', [RegisteredUserController::class, 'store']);

// Login
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Cerrar sesión
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');

// Obtener usuario autenticado
Route::get('/user', [AuthenticatedUserController::class, 'show'])->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->get('/user', [AuthenticatedUserController::class, 'show']);


Route::middleware(['auth:sanctum', 'role:admin'])->get('/admin/dashboard', function () {
    return response()->json(['message' => 'Bienvenido, administrador']);
});

Route::middleware(['auth:sanctum', 'role:user'])->get('/user/profile', function () {
    return response()->json(['message' => 'Perfil de usuario']);
});

Route::middleware(['auth:sanctum', 'role:supervisor'])->group(function () {
    Route::get('/supervisor/panel', function () {
        return response()->json(['message' => 'Bienvenido Supervisor']);
    });
});