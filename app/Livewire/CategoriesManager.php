<?php
// app/Http/Livewire/CategoriesManager.php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoriesManager extends Component
{
    use WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    
    // Propiedades del formulario
    public $categoryId;
    public $nombre;
    public $descripcion;
    
    // Para el modal de eliminación
    public $categoryToDelete;
    
    public $search = '';
    
    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string|max:1000'
    ];

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio',
        'nombre.max' => 'El nombre no debe exceder 255 caracteres',
        'descripcion.max' => 'La descripción no debe exceder 1000 caracteres'
    ];

    public function render()
    {
        $categories = Category::active()
            ->when($this->search, function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            })
            ->withCount(['activeProducts'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.categories-manager', compact('categories'));
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($categoryId)
    {
        $this->resetForm();
        $category = Category::findOrFail($categoryId);
        
        $this->categoryId = $category->id;
        $this->nombre = $category->nombre;
        $this->descripcion = $category->descripcion;
        
        $this->showEditModal = true;
    }

    public function openViewModal($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        
        $this->categoryId = $category->id;
        $this->nombre = $category->nombre;
        $this->descripcion = $category->descripcion;
        
        $this->showViewModal = true;
    }

    public function openDeleteModal($categoryId)
    {
        $this->categoryToDelete = Category::with(['activeProducts'])->findOrFail($categoryId);
        $this->showDeleteModal = true;
    }

    public function store()
    {
        $this->validate();

        Category::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => 1
        ]);

        $this->resetForm();
        $this->showCreateModal = false;
        
        session()->flash('message', 'Categoría creada exitosamente');
    }

    public function update()
    {
        $this->validate();

        $category = Category::findOrFail($this->categoryId);
        
        $category->update([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion
        ]);

        $this->resetForm();
        $this->showEditModal = false;
        
        session()->flash('message', 'Categoría actualizada exitosamente');
    }

    public function confirmDelete()
    {
        if ($this->categoryToDelete) {
            // Usar nuestro método personalizado de soft delete
            $this->categoryToDelete->softDelete();
            
            session()->flash('message', 'Categoría eliminada exitosamente');
        }
        
        $this->closeDeleteModal();
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->categoryToDelete = null;
    }

    public function resetForm()
    {
        $this->categoryId = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->categoryToDelete = null;
    }
}