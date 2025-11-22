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
        Schema::create('asientos', function (Blueprint $table) {
            $table->id();
            $table->integer('numero');
            $table->string('ubicacion',150);
            $table->timestamps();
            $table->foreignId('id_reserva')->nullable()->constrained('reservas')->onDelete('cascade');
            $table->foreignId('id_vehiculo')->constrained('vehiculos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asientos');
    }
};
