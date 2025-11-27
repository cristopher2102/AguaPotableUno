<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente', function (Blueprint $table) {
            $table->increments('idCliente');
            $table->unsignedInteger('idPersona');
            $table->string('ine_path', 255)->nullable(); // ruta de la INE

            $table->foreign('idPersona')
                  ->references('idPersona')
                  ->on('persona')
                  ->onDelete('cascade'); // si borras persona, borras cliente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente');
    }
};
