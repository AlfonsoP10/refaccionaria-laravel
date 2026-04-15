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
            $table->string('nombre'); // Ejemplo: Balatas Delanteras
            $table->string('codigo')->unique(); // SKU o Código de barras
            $table->string('marca_auto')->nullable(); // Ejemplo: Toyota, Nissan
            $table->string('modelo_auto')->nullable(); // Ejemplo: Hilux, Sentra
            $table->string('anio_auto')->nullable(); // Ejemplo: 2015-2020
            $table->string('marca_refaccion')->nullable(); // Ejemplo: Bosch, Brembo
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->boolean('activo')->default(true);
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
