<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ChoferController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\VehiculoAdminController;
use App\Http\Controllers\ReservaController;

Route::get('/', function () {
    return view('welcome');
});

// rutas de autenticacion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/{vehiculo}', [VehiculoController::class, 'show'])->name('vehiculos.show');
    Route::post('/vehiculos/{vehiculo}/reservar', [ReservaController::class, 'store'])->name('reservas.store');
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('reservas.index');

    // Rutas de Chofer
    Route::get('/chofer/dashboard/{id?}', [ChoferController::class, 'index'])->name('chofer.dashboard');
    Route::put('/chofer/vehiculo/{id}/estado', [ChoferController::class, 'updateStatus'])->name('chofer.update-status');
});

// Admin rutas
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/vehiculos', [VehiculoAdminController::class, 'index'])->name('vehiculos.index');
    Route::get('/vehiculos/crear', [VehiculoAdminController::class, 'create'])->name('vehiculos.create');
    Route::post('/vehiculos', [VehiculoAdminController::class, 'store'])->name('vehiculos.store');
    Route::get('/vehiculos/{id}/asignar-viaje', [VehiculoAdminController::class, 'asignarViaje'])->name('vehiculos.asignar-viaje');
    Route::post('/vehiculos/{id}/asignar-viaje', [VehiculoAdminController::class, 'storeViaje'])->name('vehiculos.store-viaje');
});
