<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Crear tabla pivote
        Schema::create('asiento_reserva', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reserva')->constrained('reservas')->onDelete('cascade');
            $table->foreignId('id_asiento')->constrained('asientos')->onDelete('cascade');
            $table->timestamps();
        });

        // 2. Migrar datos existentes (asientos ocupados a la tabla pivote)
        // Solo si la columna id_reserva existe y tiene datos
        if (Schema::hasColumn('asientos', 'id_reserva')) {
            $results = DB::select('SELECT id, id_reserva FROM asientos WHERE id_reserva IS NOT NULL');
            foreach ($results as $row) {
                DB::table('asiento_reserva')->insert([
                    'id_reserva' => $row->id_reserva,
                    'id_asiento' => $row->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 3. Agregar id_viaje a reservas
        Schema::table('reservas', function (Blueprint $table) {
            $table->foreignId('id_viaje')->nullable()->constrained('viajes')->onDelete('cascade');
        });

        // 4. Eliminar id_reserva de asientos
        Schema::table('asientos', function (Blueprint $table) {
            // Intentamos eliminar la foreign key primero si existe. 
            // El nombre suele ser asientos_id_reserva_foreign, pero puede variar.
            // Si falla, atrapamos el error o asumimos que no existe si es SQLite/MySQL simple.
            // En Laravel, dropForeign espera el nombre del índice o la columna.
            try {
                $table->dropForeign(['id_reserva']);
            } catch (\Exception $e) {
                // Si no existe la FK, continuamos
            }
            $table->dropColumn('id_reserva');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asientos', function (Blueprint $table) {
            $table->foreignId('id_reserva')->nullable()->constrained('reservas')->onDelete('set null');
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->dropForeign(['id_viaje']);
            $table->dropColumn('id_viaje');
        });

        Schema::dropIfExists('asiento_reserva');
    }
};
