<?php
// database/migrations/xxxx_xx_xx_create_entradas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('entradas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_proveedores')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('id_productos')->constrained('products')->onDelete('cascade');
            $table->integer('cantidad'); // obligatorio
            $table->text('observacion')->nullable(); // opcional
            $table->string('soporte')->nullable(); // opcional (puede ser ruta de archivo)
            $table->boolean('estado')->default(1); // 1 activo, 0 eliminado
            $table->timestamps();
            $table->softDeletes(); // Campo deleted_at para soft delete
        });
    }

    public function down()
    {
        Schema::dropIfExists('entradas');
    }
};