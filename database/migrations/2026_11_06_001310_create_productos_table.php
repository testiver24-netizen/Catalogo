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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias') ->nullOnDelete(); 
            // 2. Si se borra la categoría, pone este campo en NULL;
            $table->string('nombre',150);
            $table->string('codigo')->unique();
            $table->string('descripcion')->nullable();
            $table->decimal('precio_compra',10,2);
            $table->decimal('precio_venta',10,2);
             
            $table->integer('stock')->default(0); // Empieza en cero por defecto
            $table->integer('stock_minimo')->default(5); // Umbral de alerta de stock
            $table->boolean('estado')->default(true); // Para activar/desactivar el producto
            $table->string('imagen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
