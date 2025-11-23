<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\MetodoPago;
use Carbon\Carbon;

class VehiculoController extends Controller
{
    //vehiculos con chofer y estado listo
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

    //mostrar un vehiculo
    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load([
            'chofer.persona', 
            'asientos',
            'viajes' => function($query) {
                $query->where('estado', '!=', 'cancelado')
                      ->with('ruta');
            }
        ]);
        
        // Obtener el viaje ACTIVO (programado o en curso) más próximo
        // Filtramos viajes pasados (ayer o antes)
        $viaje = $vehiculo->viajes->where('estado', '!=', 'cancelado')
                          ->where('estado', '!=', 'completado')
                          ->filter(function ($v) {
                              return $v->fecha_salida >= Carbon::today();
                          })
                          ->sortBy(function($v) {
                              return $v->fecha_salida->format('Y-m-d') . ' ' . $v->hora_salida->format('H:i:s');
                          })
                          ->first();
                          
        $precio = $viaje ? $viaje->ruta->precio_base : 0;
        
        $metodosPago = MetodoPago::all();
        return view('Vehiculos.show', compact('vehiculo', 'metodosPago', 'viaje', 'precio'));
    }
}