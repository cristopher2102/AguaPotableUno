<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';//nombre de la tabla a insertar
    protected $primaryKey = 'idCliente';
    public $timestamps = false;

    protected $fillable = [
        'idPersona',
        'ine_path',
        'activo',
    ];

    // Un cliente pertenece a una persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'idPersona', 'idPersona');
    }

    // Un cliente puede tener varios contratos
    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'idCliente', 'idCliente');
    }
}
