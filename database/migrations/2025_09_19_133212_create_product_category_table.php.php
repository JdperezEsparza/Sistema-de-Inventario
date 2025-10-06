<?php
// database/migrations/xxxx_xx_xx_create_product_category_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->boolean('estado')->default(1); // 1 activo, 0 eliminado
            $table->timestamp('deleted_at')->nullable(); // Para soft delete
            $table->timestamps();

            // Índice único compuesto para evitar duplicados activos
            $table->unique(['product_id', 'category_id'], 'unique_product_category');
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_category');
    }
};