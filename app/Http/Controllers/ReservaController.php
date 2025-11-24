<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Reserva;
use App\Models\Asiento;
use App\Models\DetallePago;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    public function index()
    {
        //sacar las reservas del usuario logueado
        $reservas = Reserva::with(['usuario.persona', 'asientos.vehiculo', 'detallePagos.metodoPago'])
                           ->where('id_usuario', Auth::id())
                           ->orderBy('created_at', 'desc')
                           ->get();
        
        return view('reservas.index', compact('reservas'));
    }

    
    public function store(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'asientos' => 'required|array|min:1|max:' . $vehiculo->capacidad,
            'asientos.*' => 'integer|min:1|max:' . $vehiculo->capacidad,
            'id_metodo_pago' => 'required|exists:metodo_pagos,id',
        ]);

        // Obtener el precio base de la ruta del primer viaje activo
        $viaje = $vehiculo->viajes()->where('estado', '!=', 'cancelado')->first();
        
        if (!$viaje) {
            return back()->withErrors(['msg' => 'No hay viajes disponibles para este vehículo.']);
        }

        //sacar precio base de la ruta
        $precioUnitario = $viaje->ruta->precio_base;
        $total = count($request->asientos) * $precioUnitario;

        try {
            DB::beginTransaction();

            // Inicializar array de asientos
            $asientosParaReservar = [];

            // Verificar disponibilidad y crear asientos si no existen
            foreach ($request->asientos as $numero) {
                $asiento = Asiento::firstOrCreate(
                    ['id_vehiculo' => $vehiculo->id, 'numero' => $numero],
                    ['ubicacion' => 'General'] // Valor por defecto
                );

                // Verificar si el asiento está ocupado EN ESTE VIAJE
                // Buscamos si existe alguna reserva ACTIVA (no cancelada) para este viaje que tenga este asiento
                $ocupado = $viaje->reservas()
                                 ->where('estado', '!=', 'cancelada')
                                 ->whereHas('asientos', function($q) use ($asiento) {
                                     $q->where('asientos.id', $asiento->id);
                                 })->exists();

                if ($ocupado) {
                    throw new \Exception("El asiento $numero ya está reservado para este viaje.");
                }
                
                // Guardamos los IDs de los asientos para asociarlos luego
                $asientosParaReservar[] = $asiento->id;
            }

            // Crear Reserva
            $reserva = Reserva::create([
                'estado' => 'confirmada',
                'precio_final' => $total,
                'id_usuario' => Auth::id(),
                'id_viaje' => $viaje->id, // Asociamos la reserva al viaje actual
            ]);

            // Asociar Asientos a la Reserva (Tabla Pivote)
            $reserva->asientos()->attach($asientosParaReservar);

            // Crear Detalle Pago
            DetallePago::create([
                'monto' => $total,
                'id_reserva' => $reserva->id,
                'id_pago' => $request->id_metodo_pago,
            ]);

            // Verificar si todos los asientos están reservados para este viaje
            // Contamos cuántos asientos únicos están reservados en este viaje
            $asientosOcupadosCount = Asiento::whereHas('reservas', function($q) use ($viaje) {
                $q->where('id_viaje', $viaje->id);
            })->where('id_vehiculo', $vehiculo->id)->count();
            
            if ($asientosOcupadosCount >= $vehiculo->capacidad) {
                $vehiculo->update(['estado' => 'completo']);
            }

            DB::commit();

            return redirect()->route('vehiculos.index')->with('success', 'Reserva realizada con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => 'Error al procesar la reserva: ' . $e->getMessage()]);
        }
    }
}
