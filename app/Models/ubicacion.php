<?php
// app/Models/Ubicacion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicaciones';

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

    // Scope para obtener solo ubicaciones activas (no eliminadas)
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para obtener ubicaciones eliminadas
    public function scopeDeleted($query)
    {
        return $query->where('estado', 0)->whereNotNull('deleted_at');
    }

    // Método para soft delete personalizado
    public function softDelete()
    {
        // Antes de eliminar la ubicación, desasociar todos los productos
        $this->products()->update(['ubicacion_id' => null]);

        // Eliminar la ubicación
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

    // ========== RELACIONES ==========

    // Relación uno a muchos con productos (una ubicación puede tener muchos productos)
    public function products()
    {
        return $this->hasMany(Product::class)->where('estado', 1);
    }

    // Relación con todos los productos incluyendo eliminados
    public function allProducts()
    {
        return $this->hasMany(Product::class);
    }

    // Obtener productos activos de esta ubicación
    public function activeProducts()
    {
        return $this->hasMany(Product::class)->where('estado', 1);
    }

    // Contar productos activos en esta ubicación
    public function getActiveProductsCountAttribute()
    {
        return $this->products()->count();
    }
}