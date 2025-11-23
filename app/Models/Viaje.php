<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    protected $fillable = [
        'fecha_salida',
        'hora_salida',
        'estado',
        'duracion_hrs',
        'id_vehiculo',
        'id_ruta',
    ];

    protected $casts = [
        'fecha_salida' => 'date',
        'hora_salida' => 'datetime',
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo');
    }

    public function ruta()
    {
        return $this->belongsTo(Ruta::class, 'id_ruta');
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_viaje');
    }
}
