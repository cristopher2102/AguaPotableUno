<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Toma', function (Blueprint $table) {
            $table->increments('idToma');
            $table->integer('numero'); // número de toma, ej: 14, 17
            $table->string('calle_principal', 50)->nullable();
            $table->string('calle1', 50)->nullable();
            $table->string('calle2', 50)->nullable();
            $table->unsignedInteger('idSeccion');
            $table->unsignedInteger('idTipoToma');

            $table->foreign('idSeccion')
                  ->references('idSeccion')
                  ->on('Seccion')
                  ->onDelete('restrict');

            $table->foreign('idTipoToma')
                  ->references('idTipoToma')
                  ->on('Tipo_Toma')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Toma');
    }
};
