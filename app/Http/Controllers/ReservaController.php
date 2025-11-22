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
        $reservas = Reserva::with(['usuario.persona', 'asientos.vehiculo', 'detallePagos.metodoPago'])
                           ->where('id_usuario', Auth::id())
                           ->orderBy('created_at', 'desc')
                           ->get();
        
        return view('reservas.index', compact('reservas'));
    }

    public function store(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'asientos' => 'required|array|min:1|max:2',
            'asientos.*' => 'integer|min:1|max:' . $vehiculo->capacidad,
            'id_metodo_pago' => 'required|exists:metodo_pagos,id',
        ]);

        // Obtener el precio base de la ruta del primer viaje activo
        $viaje = $vehiculo->viajes()->where('estado', '!=', 'cancelado')->first();
        
        if (!$viaje) {
            return back()->withErrors(['msg' => 'No hay viajes disponibles para este vehículo.']);
        }

        $precioUnitario = $viaje->ruta->precio_base;
        $total = count($request->asientos) * $precioUnitario;

        try {
            DB::beginTransaction();

            // Verificar disponibilidad y crear asientos si no existen
            foreach ($request->asientos as $numero) {
                $asiento = Asiento::firstOrCreate(
                    ['id_vehiculo' => $vehiculo->id, 'numero' => $numero],
                    ['ubicacion' => 'General'] // Valor por defecto
                );

                if ($asiento->id_reserva) {
                    throw new \Exception("El asiento $numero ya está reservado.");
                }
            }

            // Crear Reserva
            $reserva = Reserva::create([
                'estado' => 'confirmada',
                'precio_final' => $total,
                'id_usuario' => Auth::id(),
            ]);

            // Actualizar Asientos
            Asiento::where('id_vehiculo', $vehiculo->id)
                   ->whereIn('numero', $request->asientos)
                   ->update(['id_reserva' => $reserva->id]);

            // Crear Detalle Pago
            DetallePago::create([
                'monto' => $total,
                'id_reserva' => $reserva->id,
                'id_pago' => $request->id_metodo_pago,
            ]);

            // Verificar si todos los asientos están reservados
            $asientosReservados = Asiento::where('id_vehiculo', $vehiculo->id)
                                         ->whereNotNull('id_reserva')
                                         ->count();
            
            if ($asientosReservados >= $vehiculo->capacidad) {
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
