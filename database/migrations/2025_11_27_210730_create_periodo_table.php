<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Periodo', function (Blueprint $table) {
            $table->increments('idPeriodo');
            $table->smallInteger('anio');          // 2025, 2026...
            $table->tinyInteger('mes');           // 1-12
            $table->string('etiqueta', 20)->nullable(); // 'Enero-2025'

            $table->unique(['anio', 'mes']);      // no repetir el mismo periodo
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Periodo');
    }
};
