<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('PagoPeriodo', function (Blueprint $table) {
            $table->increments('idPagoPeriodo');
            $table->unsignedInteger('idContrato');
            $table->unsignedInteger('idPeriodo');
            $table->decimal('monto_pagado', 10, 2);
            $table->date('fecha_pago');
            $table->unsignedInteger('idUsuarioSistema'); // quien registró el pago

            $table->foreign('idContrato')
                  ->references('idContrato')
                  ->on('Contrato')
                  ->onDelete('restrict');

            $table->foreign('idPeriodo')
                  ->references('idPeriodo')
                  ->on('Periodo')
                  ->onDelete('restrict');

            $table->foreign('idUsuarioSistema')
                  ->references('idUsuarioSistema')
                  ->on('usuario_sistema')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('PagoPeriodo');
    }
};
