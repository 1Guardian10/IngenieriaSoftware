<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asiento extends Model
{
    protected $fillable = [
        'numero',
        'ubicacion',
        'id_vehiculo',
    ];

    public function reservas()
    {
        return $this->belongsToMany(Reserva::class, 'asiento_reserva', 'id_asiento', 'id_reserva');
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class, 'id_vehiculo');
    }
}
