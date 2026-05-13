<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReservaController;

// Ruta principal
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas de clientes
Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');

// Rutas de reservas
Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::get('/reservas/crear', [ReservaController::class, 'create'])->name('reservas.create');
Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
Route::get('/reservas/editar/{id}', [ReservaController::class, 'edit'])->name('reservas.edit');
Route::post('/reservas/actualizar/{id}', [ReservaController::class, 'update'])->name('reservas.update');
Route::get('/reservas/eliminar/{id}', [ReservaController::class, 'destroy'])->name('reservas.destroy');