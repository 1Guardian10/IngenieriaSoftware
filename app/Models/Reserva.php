<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'estado',
        'precio_final',
        'id_usuario',
        'id_viaje',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function viaje()
    {
        return $this->belongsTo(Viaje::class, 'id_viaje');
    }

    public function asientos()
    {
        return $this->belongsToMany(Asiento::class, 'asiento_reserva', 'id_reserva', 'id_asiento');
    }

    public function detallePagos()
    {
        return $this->hasMany(DetallePago::class, 'id_reserva');
    }
}
