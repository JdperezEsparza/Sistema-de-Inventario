<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'deleted_at'
    ];

    protected $casts = [
        'estado' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    // Scope para obtener solo categorías activas (no eliminadas)
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para obtener categorías eliminadas
    public function scopeDeleted($query)
    {
        return $query->where('estado', 0)->whereNotNull('deleted_at');
    }

    // Método para soft delete personalizado
    public function softDelete()
    {
        // Primero eliminamos las relaciones con productos
        $this->products()->wherePivot('estado', 1)->updateExistingPivot(
            $this->products()->wherePivot('estado', 1)->pluck('product_id'),
            [
                'estado' => 0,
                'deleted_at' => now()
            ]
        );

        // Luego eliminamos la categoría
        $this->update([
            'estado' => 0,
            'deleted_at' => now()
        ]);
    }

    // Método para restaurar
    public function restore()
    {
        $this->update([
            'estado' => 1,
            'deleted_at' => null
        ]);
    }

    // Verificar si está eliminada
    public function isDeleted()
    {
        return $this->estado == 0 && !is_null($this->deleted_at);
    }

    // Accessor para mostrar el estado de forma legible
    public function getEstadoTextoAttribute()
    {
        if ($this->isDeleted()) {
            return 'Eliminada el ' . $this->deleted_at->format('d/m/Y H:i');
        }
        return $this->estado ? 'Activa' : 'Inactiva';
    }

    // Relación muchos a muchos con productos
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps()
                    ->wherePivot('estado', 1); // Solo relaciones activas por defecto
    }

    // Relación muchos a muchos incluyendo productos eliminados
    public function allProducts()
    {
        return $this->belongsToMany(Product::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps();
    }

    // Contar productos activos de la categoría
    public function getActiveProductsCountAttribute()
    {
        return $this->products()->count();
    }

    // Obtener productos activos de la categoría
    public function activeProducts()
    {
        return $this->belongsToMany(Product::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps()
                    ->wherePivot('estado', 1)
                    ->where('products.estado', 1); // Solo productos activos
    }
}