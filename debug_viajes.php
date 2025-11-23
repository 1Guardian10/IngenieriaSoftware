<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Viaje;

$viajes = Viaje::with('ruta')->get();
foreach ($viajes as $viaje) {
    echo "ID: {$viaje->id} | Ruta: {$viaje->ruta->origen}-{$viaje->ruta->destino} | Fecha: {$viaje->fecha_salida} | Hora: {$viaje->hora_salida} | Estado: {$viaje->estado}\n";
}
