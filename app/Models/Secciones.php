<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'seccion';
    protected $primaryKey = 'idSeccion';
    public $timestamps = false;

    protected $fillable = ['nombre',];
}
