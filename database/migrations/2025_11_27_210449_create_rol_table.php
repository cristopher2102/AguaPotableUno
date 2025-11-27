<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol', function (Blueprint $table) {
            $table->tinyIncrements('idRol'); // tinyint autoincrement
            $table->string('nombre_rol', 20)->unique(); // administrador, encargado
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol');
    }
};
