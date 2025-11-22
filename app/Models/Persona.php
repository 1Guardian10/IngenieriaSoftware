<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'direccion',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'id_persona');
    }
}
