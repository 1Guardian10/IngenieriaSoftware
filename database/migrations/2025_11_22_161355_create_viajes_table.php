<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('viajes', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_salida')->default(now());
            $table->time('hora_salida')->default(now());
            $table->string('estado',10);
            $table->decimal('duracion_hrs', 8, 2);
            $table->foreignId('id_vehiculo')->constrained('vehiculos')->onDelete('cascade');
            $table->foreignId('id_ruta')->constrained('rutas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
