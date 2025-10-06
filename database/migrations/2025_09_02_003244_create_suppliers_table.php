<?php
// database/migrations/xxxx_xx_xx_create_suppliers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nit'); // obligatorio
            $table->string('movil'); // obligatorio
            $table->string('fijo')->nullable(); // opcional
            $table->string('email'); // obligatorio
            $table->text('direccion'); // obligatorio
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->boolean('estado')->default(1); // 1 activo, 0 eliminado
            $table->timestamps();
            $table->softDeletes(); // Agregar soft deletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('suppliers');
    }
};