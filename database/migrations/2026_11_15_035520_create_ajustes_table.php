<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ajustes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa',150);
            $table->string('descripcion_slogan',200);
            $table->string('whatsapp_numero',20);
            $table->string('telefono',20);
            $table->string('email',50);
            $table->string('direccion',200)->nullable();
            $table->string('horario',200)->nullable();
            $table->string('whatsapp_url',200)->nullable();
            $table->string('facebook_url',200)->nullable();
            $table->text('mapa_Src')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajustes');
    }
};
