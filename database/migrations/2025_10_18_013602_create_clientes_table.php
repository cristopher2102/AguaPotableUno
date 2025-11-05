<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('segundo_nombre')->nullable();
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->string('numero_servicio')->unique();
            $table->string('numero_toma')->unique();
            $table->string('calle');
            $table->string('numero_exterior');
            $table->string('telefono', 15);
            $table->string('correo')->nullable();
            $table->string('calle_1');
            $table->string('calle_2');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
