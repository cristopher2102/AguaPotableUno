<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persona', function (Blueprint $table) {
            $table->increments('idPersona');
            $table->string('nombre', 25);
            $table->string('ap_paterno', 25);
            $table->string('ap_materno', 25)->nullable();
            $table->string('telefono', 15)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('calle', 50)->nullable();
            $table->string('num_casa', 10)->nullable();
            $table->char('curp', 18)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona');
    }
};
