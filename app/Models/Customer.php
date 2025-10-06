<?php
// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firstname',
        'lastname',
        'cc',
        'movil',
        'fijo',
        'email',
        'direccion',
        'imagen',
        'notas',
        'estado'
    ];

    protected $casts = [
        'estado' => 'boolean'
    ];

    // Fechas para soft delete
    protected $dates = ['deleted_at'];

    // Scope para obtener solo clientes activos
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Accessor para la URL de la imagen
    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return 'https://via.placeholder.com/150x150.png?text=Sin+Imagen';
    }

    // Eliminar imagen al eliminar cliente
    protected static function booted()
    {
        static::deleting(function ($customer) {
            if ($customer->imagen && Storage::disk('public')->exists($customer->imagen)) {
                Storage::disk('public')->delete($customer->imagen);
            }
        });
    }
}