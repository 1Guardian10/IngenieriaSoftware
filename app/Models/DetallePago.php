<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePago extends Model
{
    protected $fillable = [
        'monto',
        'id_pago',
        'id_reserva',
    ];

    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'id_pago');
    }

    public function reserva()
    {
        return $this->belongsTo(Reserva::class, 'id_reserva');
    }
}
