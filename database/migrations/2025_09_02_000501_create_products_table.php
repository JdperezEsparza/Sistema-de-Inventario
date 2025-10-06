<?php
// database/migrations/xxxx_xx_xx_create_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->foreignId('ubicacion_id')->nullable()
                  ->constrained('ubicaciones')
                  ->onDelete('set null'); // Nueva columna para la relación
            $table->boolean('estado')->default(1); // 1 activo, 0 eliminado
            $table->timestamp('deleted_at')->nullable(); // Para soft delete
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};