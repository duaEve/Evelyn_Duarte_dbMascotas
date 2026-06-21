<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\EspecieController; // Importamos el nuevo controlador

//  RUTAS PARA MASCOTAS
Route::get('/mascotas', [MascotaController::class, 'index']);
Route::post('/mascotas', [MascotaController::class, 'store']);
Route::delete('/mascotas/{id}', [MascotaController::class, 'destroy']);

//  RUTAS PARA ESPECIES
Route::get('/especies', [EspecieController::class, 'index']);   // Ahora apunta a EspecieController
Route::post('/especies', [EspecieController::class, 'store']);  // Para agregar nuevas especies
Route::delete('/especies/{id}', [EspecieController::class, 'destroy']); // Para borrar especies