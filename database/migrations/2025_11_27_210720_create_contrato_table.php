<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Contrato', function (Blueprint $table) {
            $table->increments('idContrato');
            $table->unsignedInteger('idCliente');
            $table->unsignedInteger('idToma');
            $table->string('num_contrato', 20)->unique(); // Ej: "1142"
            $table->string('calle_principal', 50)->nullable(); // dirección del inmueble
            $table->string('calle1', 50)->nullable();
            $table->string('calle2', 50)->nullable();
            $table->string('num_casa', 10)->nullable();
            $table->date('fecha_alta')->nullable();
            $table->boolean('activo')->default(true);

            $table->foreign('idCliente')
                  ->references('idCliente')
                  ->on('cliente')
                  ->onDelete('restrict');

            $table->foreign('idToma')
                  ->references('idToma')
                  ->on('Toma')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Contrato');
    }
};
