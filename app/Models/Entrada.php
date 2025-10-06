<?php
// app/Models/Entrada.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrada extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'entradas';

    protected $fillable = [
        'id_proveedores',
        'id_productos', 
        'cantidad',
        'observacion',
        'soporte',
        'estado'
    ];

    protected $casts = [
        'estado' => 'boolean',
        'cantidad' => 'integer'
    ];

    // Relación con Supplier (Proveedor)
    public function proveedor()
    {
        return $this->belongsTo(Supplier::class, 'id_proveedores');
    }

    // Relación con Product (Producto)
    public function producto()
    {
        return $this->belongsTo(Product::class, 'id_productos');
    }

    // Scope para entradas activas
    public function scopeActivo($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para entradas inactivas
    public function scopeInactivo($query)
    {
        return $query->where('estado', 0);
    }

    // Accessor para el estado en texto
    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }
}