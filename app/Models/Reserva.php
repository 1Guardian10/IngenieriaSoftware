<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'estado',
        'precio_final',
        'id_usuario',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function asientos()
    {
        return $this->hasMany(Asiento::class, 'id_reserva');
    }

    public function detallePagos()
    {
        return $this->hasMany(DetallePago::class, 'id_reserva');
    }
}
