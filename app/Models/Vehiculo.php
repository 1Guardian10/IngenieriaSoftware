<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = [
        'placa',
        'marca',
        'modelo',
        'capacidad',
        'estado',
        'id_chofer',
    ];

    public function chofer()
    {
        return $this->belongsTo(User::class, 'id_chofer');
    }

    public function asientos()
    {
        return $this->hasMany(Asiento::class, 'id_vehiculo');
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class, 'id_vehiculo');
    }
}
