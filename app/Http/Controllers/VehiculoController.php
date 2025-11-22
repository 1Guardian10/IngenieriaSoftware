<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;

class VehiculoController extends Controller
{

    public function index()
    {
        $vehiculos = Vehiculo::with('chofer.persona')
                      ->where('estado', 'listo')
                      ->orderBy('updated_at', 'asc')
                      ->get();

        return view('Vehiculos.index', [
            'items' => $vehiculos,
        ]);
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load([
            'chofer.persona', 
            'asientos',
            'viajes' => function($query) {
                $query->where('estado', '!=', 'cancelado')
                      ->orderBy('fecha_salida', 'asc')
                      ->orderBy('hora_salida', 'asc')
                      ->with('ruta');
            }
        ]);
        
        $metodosPago = \App\Models\MetodoPago::all();
        return view('Vehiculos.show', compact('vehiculo', 'metodosPago'));
    }
}
