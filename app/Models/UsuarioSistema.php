<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UsuarioSistema extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario_sistema'; // nombre real de la tabla

    protected $primaryKey = 'idUsuarioSistema';

    public $timestamps = false; // porque no tenemos created_at / updated_at

    protected $fillable = [
        'usuario',
        'password_hash',
        'idPersona',
        'activo',
    ];

    protected $hidden = [
        'password_hash'
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
