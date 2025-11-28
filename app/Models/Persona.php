<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'idPersona';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'ap_paterno',
        'ap_materno',
        'telefono',
        'email',
        'calle',
        'num_casa',
        'curp',
    ];

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'idPersona', 'idPersona');
    }
}
