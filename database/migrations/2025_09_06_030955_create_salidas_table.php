<?php
// database/migrations/xxxx_xx_xx_create_salidas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_customers')->constrained('customers')->onDelete('cascade');
            $table->foreignId('id_productos')->constrained('products')->onDelete('cascade');
            $table->integer('cantidad'); // obligatorio
            $table->string('soporte')->nullable(); // archivo de soporte opcional
            $table->text('observacion')->nullable(); // observación opcional
            $table->boolean('estado')->default(1); // obligatorio - 1 activo, 0 inactivo
            $table->timestamp('deleted_at')->nullable(); // soft delete
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salidas');
    }
};