<?php
// app/Models/Supplier.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'nit',
        'movil',
        'fijo',
        'email',
        'descripcion',
        'imagen',
        'direccion',
        'estado'
    ];

    protected $casts = [
        'estado' => 'boolean'
    ];

    protected $dates = ['deleted_at'];

    // Scope para obtener solo proveedores activos (estado = 1 y no eliminados)
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para obtener solo no eliminados (soft delete)
    public function scopeNotDeleted($query)
    {
        return $query->whereNull('deleted_at');
    }

    // Accessor para la URL de la imagen
    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return 'https://via.placeholder.com/150x150.png?text=Sin+Imagen';
    }

    // Eliminar imagen al eliminar proveedor
    protected static function booted()
    {
        // Al hacer soft delete, cambiar estado a 0
        static::deleting(function ($supplier) {
            if (!$supplier->isForceDeleting()) {
                $supplier->estado = 0;
                $supplier->save();
            } else {
                // Solo eliminar imagen si es eliminación permanente
                if ($supplier->imagen && Storage::disk('public')->exists($supplier->imagen)) {
                    Storage::disk('public')->delete($supplier->imagen);
                }
            }
        });
    }
}