<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $fillable = [
        'origen',
        'destino',
        'precio_base',
    ];

    public function viajes()
    {
        return $this->hasMany(Viaje::class, 'id_ruta');
    }
}
