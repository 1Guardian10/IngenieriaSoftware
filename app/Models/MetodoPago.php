<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodoPago extends Model
{
    protected $fillable = [
        'nombre',
    ];

    public function detallePagos()
    {
        return $this->hasMany(DetallePago::class, 'id_pago');
    }
}
