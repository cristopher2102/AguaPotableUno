<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Tipo_Toma', function (Blueprint $table) {
            $table->increments('idTipoToma');
            $table->string('nombre', 30);            // básico, residencial, tienda...
            $table->decimal('precio', 10, 2);        // 50.00, 70.00
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Tipo_Toma');
    }
};
