<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_rol', function (Blueprint $table) {
            $table->unsignedInteger('idUsuarioSistema');
            $table->unsignedTinyInteger('idRol');

            $table->primary(['idUsuarioSistema', 'idRol']);

            $table->foreign('idUsuarioSistema')
                  ->references('idUsuarioSistema')
                  ->on('usuario_sistema')
                  ->onDelete('cascade');

            $table->foreign('idRol')
                  ->references('idRol')
                  ->on('rol')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_rol');
    }
};
