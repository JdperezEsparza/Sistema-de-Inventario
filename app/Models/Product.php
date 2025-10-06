<?php
// app/Models/Product.php - ACTUALIZADO CON RELACIÓN UBICACIONES

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'precio',
        'stock',
        'ubicacion_id', // NUEVO: agregamos ubicacion_id
        'estado',
        'deleted_at'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'estado' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    // Scope para obtener solo productos activos (no eliminados)
    public function scopeActive($query)
    {
        return $query->where('estado', 1);
    }

    // Scope para obtener productos eliminados
    public function scopeDeleted($query)
    {
        return $query->where('estado', 0)->whereNotNull('deleted_at');
    }

    // Accessor para la URL de la imagen
    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            if (Storage::disk('public')->exists($this->imagen)) {
                return Storage::disk('public')->url($this->imagen);
            }
        }
        return 'https://via.placeholder.com/150x150.png?text=Sin+Imagen';
    }

    // Método para soft delete personalizado
    public function softDelete()
    {
        // Primero eliminamos las relaciones con categorías
        $this->categories()->wherePivot('estado', 1)->updateExistingPivot(
            $this->categories()->wherePivot('estado', 1)->pluck('category_id'),
            [
                'estado' => 0,
                'deleted_at' => now()
            ]
        );

        // Luego eliminamos el producto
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

    // Verificar si está eliminado
    public function isDeleted()
    {
        return $this->estado == 0 && !is_null($this->deleted_at);
    }

    // Accessor para mostrar el estado de forma legible
    public function getEstadoTextoAttribute()
    {
        if ($this->isDeleted()) {
            return 'Eliminado el ' . $this->deleted_at->format('d/m/Y H:i');
        }
        return $this->estado ? 'Activo' : 'Inactivo';
    }

    // ========== RELACIONES CON CATEGORÍAS ==========

    // Relación muchos a muchos con categorías
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps()
                    ->wherePivot('estado', 1); // Solo relaciones activas por defecto
    }

    // Relación muchos a muchos incluyendo categorías eliminadas
    public function allCategories()
    {
        return $this->belongsToMany(Category::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps();
    }

    // Contar categorías activas del producto
    public function getActiveCategoriesCountAttribute()
    {
        return $this->categories()->count();
    }

    // Obtener categorías activas del producto
    public function activeCategories()
    {
        return $this->belongsToMany(Category::class, 'product_category')
                    ->withPivot(['estado', 'deleted_at'])
                    ->withTimestamps()
                    ->wherePivot('estado', 1)
                    ->where('categories.estado', 1); // Solo categorías activas
    }

    // ========== RELACIÓN CON UBICACIONES ==========

    // NUEVO: Relación muchos a uno con ubicaciones (muchos productos pueden estar en una ubicación)
    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class)->where('estado', 1);
    }

    // NUEVO: Relación con ubicación incluyendo eliminadas
    public function allUbicacion()
    {
        return $this->belongsTo(Ubicacion::class);
    }

    // NUEVO: Obtener el nombre de la ubicación o "Sin ubicación"
    public function getUbicacionNombreAttribute()
    {
        return $this->ubicacion ? $this->ubicacion->nombre : 'Sin ubicación';
    }

    // ========== MÉTODOS PARA MANEJAR CATEGORÍAS ==========

    // Método para asignar categorías al producto
    public function assignCategories(array $categoryIds)
    {
        $syncData = [];

        foreach ($categoryIds as $categoryId) {
            $syncData[$categoryId] = [
                'estado' => 1,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        $this->allCategories()->sync($syncData);
    }

    // Método para agregar una categoría específica
    public function addCategory($categoryId)
    {
        // Verificar si ya existe la relación
        $existing = $this->allCategories()->where('category_id', $categoryId)->first();
        
        if ($existing) {
            // Si existe pero está eliminada, la restauramos
            if ($existing->pivot->estado == 0) {
                $this->categories()->updateExistingPivot($categoryId, [
                    'estado' => 1,
                    'deleted_at' => null
                ]);
            }
        } else {
            // Si no existe, la creamos
            $this->categories()->attach($categoryId, [
                'estado' => 1,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    // Método para remover una categoría específica
    public function removeCategory($categoryId)
    {
        $this->categories()->updateExistingPivot($categoryId, [
            'estado' => 0,
            'deleted_at' => now()
        ]);
    }

    // ========== MÉTODOS PARA MANEJAR UBICACIONES ==========

    // NUEVO: Método para asignar una ubicación al producto
    public function assignUbicacion($ubicacionId)
    {
        $this->update(['ubicacion_id' => $ubicacionId]);
    }

    // NUEVO: Método para quitar la ubicación del producto
    public function removeUbicacion()
    {
        $this->update(['ubicacion_id' => null]);
    }

    // ========== EVENTOS DEL MODELO ==========

    // Eliminar imagen al eliminar producto definitivamente
    protected static function booted()
    {
        static::deleting(function ($product) {
            if ($product->imagen && Storage::disk('public')->exists($product->imagen)) {
                Storage::disk('public')->delete($product->imagen);
            }
        });
    }
}