<?php
// app/Livewire/UbicacionesManager.php

namespace App\Livewire;

use App\Models\Ubicacion;
use Livewire\Component;
use Livewire\WithPagination;

class UbicacionesManager extends Component
{
    use WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    
    // Propiedades del formulario
    public $ubicacionId;
    public $nombre;
    public $descripcion;
    
    // Para el modal de eliminación
    public $ubicacionToDelete;
    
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
        $ubicaciones = Ubicacion::active()
            ->withCount(['activeProducts'])
            ->when($this->search, function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.ubicaciones-manager', compact('ubicaciones'));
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

    public function openEditModal($ubicacionId)
    {
        $this->resetForm();
        $ubicacion = Ubicacion::findOrFail($ubicacionId);
        
        $this->ubicacionId = $ubicacion->id;
        $this->nombre = $ubicacion->nombre;
        $this->descripcion = $ubicacion->descripcion;
        
        $this->showEditModal = true;
    }

    public function openViewModal($ubicacionId)
    {
        $ubicacion = Ubicacion::with('activeProducts')->findOrFail($ubicacionId);
        
        $this->ubicacionId = $ubicacion->id;
        $this->nombre = $ubicacion->nombre;
        $this->descripcion = $ubicacion->descripcion;
        
        $this->showViewModal = true;
    }

    public function openDeleteModal($ubicacionId)
    {
        $this->ubicacionToDelete = Ubicacion::with('activeProducts')->findOrFail($ubicacionId);
        $this->showDeleteModal = true;
    }

    public function store()
    {
        $this->validate();

        Ubicacion::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => 1
        ]);

        $this->resetForm();
        $this->showCreateModal = false;
        
        session()->flash('message', 'Ubicación creada exitosamente');
    }

    public function update()
    {
        $this->validate();

        $ubicacion = Ubicacion::findOrFail($this->ubicacionId);
        
        $ubicacion->update([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion
        ]);

        $this->resetForm();
        $this->showEditModal = false;
        
        session()->flash('message', 'Ubicación actualizada exitosamente');
    }

    public function confirmDelete()
    {
        if ($this->ubicacionToDelete) {
            // Usar nuestro método personalizado de soft delete
            $this->ubicacionToDelete->softDelete();
            
            session()->flash('message', 'Ubicación eliminada exitosamente');
        }
        
        $this->closeDeleteModal();
    }

    public function restore($ubicacionId)
    {
        $ubicacion = Ubicacion::findOrFail($ubicacionId);
        $ubicacion->restore();
        
        session()->flash('message', 'Ubicación restaurada exitosamente');
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->ubicacionToDelete = null;
    }

    public function resetForm()
    {
        $this->ubicacionId = null;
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
        $this->ubicacionToDelete = null;
    }
}