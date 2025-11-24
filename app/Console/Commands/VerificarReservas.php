<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reserva;
use App\Models\Viaje;

class VerificarReservas extends Command
{
    protected $signature = 'reservas:verificar';
    protected $description = 'Verifica el estado de las reservas en la base de datos';

    public function handle()
    {
        $this->info('=== VERIFICACIÓN DE RESERVAS ===');
        $this->newLine();

        $reservas = Reserva::with(['asientos', 'viaje'])->get();

        if ($reservas->isEmpty()) {
            $this->info('✅ No hay reservas en el sistema.');
            return 0;
        }

        $this->info("Total de reservas: {$reservas->count()}");
        $this->newLine();

        $problemas = 0;

        foreach ($reservas as $reserva) {
            $this->line("Reserva ID: {$reserva->id}");
            $this->line("  - Estado: {$reserva->estado}");
            $this->line("  - ID Viaje: " . ($reserva->id_viaje ?? 'NULL ❌'));
            $this->line("  - ID Usuario: {$reserva->id_usuario}");
            
            $asientos = $reserva->asientos->pluck('numero')->sort()->implode(', ');
            $this->line("  - Asientos: [{$asientos}]");

            if (!$reserva->id_viaje) {
                $this->error("  ⚠️  PROBLEMA: Esta reserva no tiene viaje asignado!");
                $problemas++;
            } elseif (!$reserva->viaje) {
                $this->error("  ⚠️  PROBLEMA: El viaje ID {$reserva->id_viaje} no existe!");
                $problemas++;
            } else {
                $viaje = $reserva->viaje;
                $this->line("  - Viaje: {$viaje->id} (Estado: {$viaje->estado})");
            }

            $this->newLine();
        }

        if ($problemas > 0) {
            $this->warn("Se encontraron {$problemas} problema(s).");
            $this->newLine();
            $this->info('Para limpiar las reservas problemáticas, ejecuta:');
            $this->line('  php artisan reservas:limpiar');
        } else {
            $this->info('✅ Todas las reservas están correctas.');
        }

        return 0;
    }
}
