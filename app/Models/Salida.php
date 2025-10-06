<?php
// app/Models/Salida.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Salida extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id_customers',
        'id_productos',
        'cantidad',
        'soporte',
        'observacion',
        'estado'
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'estado' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // Boot method para manejar soft delete y estado
    protected static function boot()
    {
        parent::boot();
        
        // Cuando se elimina (soft delete), cambiar estado a 0
        static::deleting(function ($salida) {
            $salida->estado = false;
            $salida->save();
        });
        
        // Cuando se restaura, cambiar estado a 1
        static::restoring(function ($salida) {
            $salida->estado = true;
        });
    }

    // Relación con Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customers');
    }

    // Relación con Product
    public function producto()
    {
        return $this->belongsTo(Product::class, 'id_productos');
    }

    // Accessor para obtener el nombre completo del cliente
    public function getCustomerFullNameAttribute()
    {
        return $this->customer ? $this->customer->firstname . ' ' . $this->customer->lastname : 'N/A';
    }

    // Scope para salidas activas (estado = 1 y no eliminadas)
    public function scopeActive($query)
    {
        return $query->where('estado', true)->whereNull('deleted_at');
    }

    // Scope para salidas inactivas
    public function scopeInactive($query)
    {
        return $query->where('estado', false);
    }
}