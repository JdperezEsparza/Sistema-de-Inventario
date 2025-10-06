<?php
// database/migrations/xxxx_xx_xx_create_customers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('firstname'); // obligatorio
            $table->string('lastname');  // obligatorio
            $table->string('cc');        // obligatorio (cédula o identificación)
            $table->string('movil');     // obligatorio
            $table->string('fijo')->nullable(); // opcional
            $table->string('email');     // obligatorio
            $table->text('direccion');   // obligatorio
            $table->string('imagen')->nullable(); // opcional
            $table->text('notas')->nullable();    // opcional
            $table->boolean('estado')->default(1); // 1 activo, 0 eliminado
            $table->timestamps();
            $table->softDeletes(); // Añade deleted_at para soft deletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};