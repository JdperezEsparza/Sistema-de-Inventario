<?php
// app/Models/ProductCategory.php - MODELO PIVOT OPCIONAL

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductCategory extends Pivot
{
    protected $table = 'product_category';
    
    protected $fillable = [
        'product_id',
        'category_id',
        'estado',
        'deleted_at'
    ];

    protected $casts = [
        'estado' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    // Relación con producto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relación con categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope para obtener solo relaciones activas
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para obtener relaciones eliminadas
    public function scopeDeleted($query)
    {
        return $query->where('estado', 0)->whereNotNull('deleted_at');
    }

    // Método para soft delete
    public function softDelete()
    {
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
}