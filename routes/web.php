<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'show'])->name('vehiculos.show');
    Route::post('/vehiculos/{vehiculo}/reservar', [App\Http\Controllers\ReservaController::class, 'store'])->name('reservas.store');
    Route::get('/mis-reservas', [App\Http\Controllers\ReservaController::class, 'index'])->name('reservas.index');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/vehiculos', [App\Http\Controllers\Admin\VehiculoAdminController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/crear', [App\Http\Controllers\Admin\VehiculoAdminController::class, 'create'])->name('vehiculos.create');
    Route::post('/vehiculos', [App\Http\Controllers\Admin\VehiculoAdminController::class, 'store'])->name('vehiculos.store');
    Route::get('/vehiculos/{id}/asignar-viaje', [App\Http\Controllers\Admin\VehiculoAdminController::class, 'asignarViaje'])->name('vehiculos.asignar-viaje');
    Route::post('/vehiculos/{id}/asignar-viaje', [App\Http\Controllers\Admin\VehiculoAdminController::class, 'storeViaje'])->name('vehiculos.store-viaje');
});
