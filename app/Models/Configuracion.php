<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    //
        use HasFactory;

    protected $fillable = [
        'nombre_tienda',
        'correo_contacto',
        'telefono',
        'direccion',
        'moneda',
        'estado',

    ];
}
