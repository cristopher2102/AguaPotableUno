<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'segundo_nombre',
        'apellido_paterno',
        'apellido_materno',
        'numero_servicio',
        'numero_toma',
        'calle',
        'numero_exterior',
        'telefono',
        'correo',
        'calle_1',
        'calle_2',
    ];
}
