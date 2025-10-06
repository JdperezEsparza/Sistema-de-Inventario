<?php
// app/Livewire/ProductsManager.php - ACTUALIZADO CON UBICACIONES COMPLETO

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Models\Ubicacion; // NUEVO: Importar modelo Ubicacion
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class ProductsManager extends Component
{
    use WithFileUploads, WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    
    // Propiedades del formulario
    public $productId;
    public $nombre;
    public $descripcion;
    public $imagen;
    public $imagenTemporal;
    public $precio;
    public $stock;
    public $selectedCategories = [];
    public $selectedUbicacion = null; // NUEVO: ubicación seleccionada
    
    // Para el modal de eliminación
    public $productToDelete;
    
    public $search = '';
    public $categoryFilter = '';
    public $ubicacionFilter = ''; // NUEVO: filtro por ubicación
    
    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'precio' => 'nullable|numeric|min:0',
        'stock' => 'nullable|integer|min:0',
        'imagenTemporal' => 'nullable|image|max:2048',
        'selectedCategories' => 'array',
        'selectedCategories.*' => 'exists:categories,id',
        'selectedUbicacion' => 'nullable|exists:ubicaciones,id' // NUEVO: validación ubicación
    ];

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio',
        'precio.numeric' => 'El precio debe ser un número',
        'precio.min' => 'El precio debe ser mayor o igual a 0',
        'stock.integer' => 'El stock debe ser un número entero',
        'stock.min' => 'El stock debe ser mayor o igual a 0',
        'imagenTemporal.image' => 'El archivo debe ser una imagen',
        'imagenTemporal.max' => 'La imagen no debe pesar más de 2MB',
        'selectedCategories.array' => 'Las categorías deben ser un arreglo',
        'selectedCategories.*.exists' => 'Una o más categorías seleccionadas no son válidas',
        'selectedUbicacion.exists' => 'La ubicación seleccionada no es válida'
    ];

    public function render()
    {
        $products = Product::active()
            ->with(['activeCategories', 'ubicacion'])
            ->when($this->search, function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryFilter, function ($query) {
                $query->whereHas('activeCategories', function ($q) {
                    $q->where('categories.id', $this->categoryFilter);
                });
            })
            ->when($this->ubicacionFilter, function ($query) { // NUEVO: filtro por ubicación
                if ($this->ubicacionFilter === 'sin_ubicacion') {
                    $query->whereNull('ubicacion_id');
                } else {
                    $query->where('ubicacion_id', $this->ubicacionFilter);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $categories = Category::active()->orderBy('nombre')->get();
        $ubicaciones = Ubicacion::active()->orderBy('nombre')->get(); // NUEVO: obtener ubicaciones

        return view('livewire.products-manager', compact('products', 'categories', 'ubicaciones'));
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingUbicacionFilter() // NUEVO: método para filtro de ubicación
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($productId)
    {
        $this->resetForm();
        $product = Product::with(['activeCategories', 'ubicacion'])->findOrFail($productId);
        
        $this->productId = $product->id;
        $this->nombre = $product->nombre;
        $this->descripcion = $product->descripcion;
        $this->imagen = $product->imagen;
        $this->precio = $product->precio;
        $this->stock = $product->stock;
        $this->selectedCategories = $product->activeCategories->pluck('id')->toArray();
        $this->selectedUbicacion = $product->ubicacion_id; // NUEVO: cargar ubicación
        
        $this->showEditModal = true;
    }

    public function openViewModal($productId)
    {
        $product = Product::with(['activeCategories', 'ubicacion'])->findOrFail($productId);
        
        $this->productId = $product->id;
        $this->nombre = $product->nombre;
        $this->descripcion = $product->descripcion;
        $this->imagen = $product->imagen;
        $this->precio = $product->precio;
        $this->stock = $product->stock;
        $this->selectedCategories = $product->activeCategories->pluck('id')->toArray();
        $this->selectedUbicacion = $product->ubicacion_id; // NUEVO: cargar ubicación
        
        $this->showViewModal = true;
    }

    public function openDeleteModal($productId)
    {
        $this->productToDelete = Product::with(['activeCategories', 'ubicacion'])->findOrFail($productId);
        $this->showDeleteModal = true;
    }

    public function store()
    {
        $this->validate();

        $imagePath = null;
        if ($this->imagenTemporal) {
            $imagePath = $this->imagenTemporal->store('products', 'public');
        }

        $product = Product::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'imagen' => $imagePath,
            'precio' => $this->precio !== "" ? $this->precio : null,
            'stock' => $this->stock !== "" ? $this->stock : 0,
            'ubicacion_id' => $this->selectedUbicacion, // NUEVO: asignar ubicación
            'estado' => 1
        ]);

        // Asignar categorías al producto
        if (!empty($this->selectedCategories)) {
            $product->assignCategories($this->selectedCategories);
        }

        $this->resetForm();
        $this->showCreateModal = false;
        
        session()->flash('message', 'Producto creado exitosamente');
    }

    public function update()
    {
        $this->validate();

        $product = Product::findOrFail($this->productId);
        
        $imagePath = $product->imagen;
        
        if ($this->imagenTemporal) {
            // Eliminar imagen anterior si existe
            if ($product->imagen && Storage::disk('public')->exists($product->imagen)) {
                Storage::disk('public')->delete($product->imagen);
            }
            $imagePath = $this->imagenTemporal->store('products', 'public');
        }

        $product->update([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'imagen' => $imagePath,
            'precio' => $this->precio !== "" ? $this->precio : null,
            'stock' => $this->stock !== "" ? $this->stock : 0,
            'ubicacion_id' => $this->selectedUbicacion // NUEVO: actualizar ubicación
        ]);

        // Actualizar categorías del producto
        $product->assignCategories($this->selectedCategories ?? []);

        $this->resetForm();
        $this->showEditModal = false;
        
        session()->flash('message', 'Producto actualizado exitosamente');
    }

    public function confirmDelete()
    {
        if ($this->productToDelete) {
            // Usar nuestro método personalizado de soft delete
            $this->productToDelete->softDelete();
            
            session()->flash('message', 'Producto eliminado exitosamente');
        }
        
        $this->closeDeleteModal();
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->productToDelete = null;
    }

    public function resetForm()
    {
        $this->productId = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->imagen = null;
        $this->imagenTemporal = null;
        $this->precio = '';
        $this->stock = '';
        $this->selectedCategories = [];
        $this->selectedUbicacion = null; // NUEVO: resetear ubicación
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->productToDelete = null;
    }

    // Método para limpiar filtro de categoría
    public function clearCategoryFilter()
    {
        $this->categoryFilter = '';
    }

    // NUEVO: Método para limpiar filtro de ubicación
    public function clearUbicacionFilter()
    {
        $this->ubicacionFilter = '';
    }
}