<?php

// app/Models/Cliente.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';      // o el nombre real de tu tabla
    protected $primaryKey = 'idCliente';
    public $timestamps = false;         // si tu tabla no tiene created_at/updated_at

    protected $fillable = [
        'nombre', 'apaterno', 'amaterno', 'correo', 'telefono',
    ];
}
