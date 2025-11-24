<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Viaje;
use App\Models\Reserva;
use App\Models\Vehiculo;
use App\Models\Asiento;

class DebugReservas extends Command
{
    protected $signature = 'debug:reservas {vehiculo_id?}';
    protected $description = 'Muestra información de debug sobre reservas y asientos';

    public function handle()
    {
        $vehiculoId = $this->argument('vehiculo_id');

        $this->info('=== DEBUG DE RESERVAS ===');
        $this->newLine();

        // Listar todos los vehículos
        $this->info('📋 VEHÍCULOS:');
        $vehiculos = Vehiculo::with('chofer.persona')->get();
        foreach ($vehiculos as $v) {
            $chofer = $v->chofer->persona ?? null;
            $this->line("  ID: {$v->id} | Placa: {$v->placa} | {$v->marca} {$v->modelo} | Estado: {$v->estado} | Chofer: " . ($chofer ? "{$chofer->nombre} {$chofer->apellido}" : 'N/A'));
        }
        $this->newLine();

        // Listar viajes
        $this->info('🚌 VIAJES:');
        $viajes = Viaje::with(['vehiculo', 'ruta', 'reservas'])->orderBy('id', 'desc')->get();
        foreach ($viajes as $viaje) {
            $reservasCount = $viaje->reservas()->where('estado', '!=', 'cancelada')->count();
            $this->line("  ID: {$viaje->id} | Vehículo: {$viaje->vehiculo->placa} | Ruta: {$viaje->ruta->origen} → {$viaje->ruta->destino} | Estado: {$viaje->estado} | Fecha: {$viaje->fecha_salida->format('d/m/Y')} | Reservas activas: {$reservasCount}");
        }
        $this->newLine();

        // Listar reservas
        $this->info('🎫 RESERVAS:');
        $reservas = Reserva::with(['viaje.vehiculo', 'usuario', 'asientos'])->orderBy('id', 'desc')->get();
        if ($reservas->isEmpty()) {
            $this->warn('  No hay reservas en el sistema');
        } else {
            foreach ($reservas as $reserva) {
                $asientos = $reserva->asientos->pluck('numero')->sort()->implode(', ');
                $vehiculo = $reserva->viaje->vehiculo->placa ?? 'N/A';
                $this->line("  ID: {$reserva->id} | Viaje: {$reserva->id_viaje} | Vehículo: {$vehiculo} | Estado: {$reserva->estado} | Asientos: [{$asientos}] | Usuario: {$reserva->usuario->name}");
            }
        }
        $this->newLine();

        // Si se especificó un vehículo, mostrar detalles
        if ($vehiculoId) {
            $vehiculo = Vehiculo::find($vehiculoId);
            if (!$vehiculo) {
                $this->error("Vehículo ID {$vehiculoId} no encontrado");
                return 1;
            }

            // Cargar viajes con reservas
            $vehiculo->load([
                'viajes' => function($query) {
                    $query->where('estado', '!=', 'cancelado')
                          ->with([
                              'ruta',
                              'reservas' => function($q) {
                                  $q->where('estado', '!=', 'cancelada')
                                    ->with('asientos');
                              }
                          ]);
                }
            ]);
            
            // Obtener viaje activo usando la MISMA lógica que VehiculoController
            $viajesActivos = $vehiculo->viajes
                              ->where('estado', '!=', 'cancelado')
                              ->where('estado', '!=', 'completado');
            
            // Si hay viajes con reservas, priorizar esos
            $viajeConReservas = $viajesActivos->filter(function($v) {
                return $v->reservas->where('estado', '!=', 'cancelada')->count() > 0;
            })->sortBy(function($v) {
                return $v->fecha_salida->format('Y-m-d') . ' ' . $v->hora_salida->format('H:i:s');
            })->first();
            
            // Si no hay viajes con reservas, tomar el más próximo
            $viaje = $viajeConReservas ?? $viajesActivos->sortBy(function($v) {
                return $v->fecha_salida->format('Y-m-d') . ' ' . $v->hora_salida->format('H:i:s');
            })->first();

            if (!$viaje) {
                $this->warn('  No hay viajes activos para este vehículo');
            } else {
                $this->line("  Viaje ID: {$viaje->id}");
                $this->line("  Ruta: {$viaje->ruta->origen} → {$viaje->ruta->destino}");
                $this->line("  Estado: {$viaje->estado}");
                $this->line("  Fecha: {$viaje->fecha_salida->format('d/m/Y')} {$viaje->hora_salida->format('H:i')}");
                $this->newLine();

                // Mostrar asientos ocupados
                $asientosOcupados = $viaje->reservas
                    ->where('estado', '!=', 'cancelada')
                    ->flatMap(fn($r) => $r->asientos)
                    ->pluck('numero')
                    ->sort()
                    ->unique()
                    ->values();

                $this->line("  Asientos ocupados: [" . $asientosOcupados->implode(', ') . "]");
                $this->line("  Asientos disponibles: " . ($vehiculo->capacidad - $asientosOcupados->count()) . " de {$vehiculo->capacidad}");
                
                // Mostrar mapa de asientos
                $this->newLine();
                $this->line("  Mapa de asientos:");
                for ($i = 1; $i <= $vehiculo->capacidad; $i++) {
                    $status = $asientosOcupados->contains($i) ? '🔴 OCUPADO' : '🟢 LIBRE';
                    $this->line("    Asiento {$i}: {$status}");
                }
            }
        }

        return 0;
    }
}
