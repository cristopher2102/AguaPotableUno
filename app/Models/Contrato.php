<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    protected $table = 'contrato';
    protected $primaryKey = 'idContrato';
    public $timestamps = false;

    protected $fillable = [
        'idCliente',
        'idToma',
        'num_contrato',
        'calle_principal',
        'calle1',
        'calle2',
        'num_casa',
        'fecha_alta',
        'activo',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idCliente', 'idCliente');
    }
}
