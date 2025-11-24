<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LimpiarReservasPrueba extends Command
{
    protected $signature = 'reservas:limpiar';
    protected $description = 'Limpia todas las reservas de prueba y resetea los asientos';

    public function handle()
    {
        $this->warn('⚠️  ADVERTENCIA: Este comando eliminará TODAS las reservas y datos de pago.');
        
        if (!$this->confirm('¿Estás seguro de continuar?')) {
            $this->info('Operación cancelada.');
            return 0;
        }

        try {
            DB::beginTransaction();

            // Contar registros antes
            $reservasCount = DB::table('reservas')->count();
            $asientoReservaCount = DB::table('asiento_reserva')->count();
            $detallesPagoCount = DB::table('detalle_pagos')->count();

            $this->info("Eliminando {$asientoReservaCount} relaciones asiento-reserva...");
            DB::table('asiento_reserva')->delete();

            $this->info("Eliminando {$detallesPagoCount} detalles de pago...");
            DB::table('detalle_pagos')->delete();

            $this->info("Eliminando {$reservasCount} reservas...");
            DB::table('reservas')->delete();

            // Resetear vehículos a estado 'listo'
            $vehiculosActualizados = DB::table('vehiculos')
                ->where('estado', 'completo')
                ->update(['estado' => 'listo']);

            $this->info("Reseteando {$vehiculosActualizados} vehículos a estado 'listo'...");

            DB::commit();

            $this->newLine();
            $this->info('✅ Limpieza completada exitosamente!');
            $this->line("  - {$reservasCount} reservas eliminadas");
            $this->line("  - {$asientoReservaCount} relaciones asiento-reserva eliminadas");
            $this->line("  - {$detallesPagoCount} detalles de pago eliminados");
            $this->line("  - {$vehiculosActualizados} vehículos reseteados");
            $this->newLine();
            $this->info('Ahora puedes crear nuevas reservas sin problemas.');

            return 0;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Error al limpiar las reservas: ' . $e->getMessage());
            return 1;
        }
    }
}
