<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Seccion', function (Blueprint $table) {
            $table->increments('idSeccion');
            $table->string('nombre', 50); // 'Sección 1', 'Sección 2', etc.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Seccion');
    }
};
