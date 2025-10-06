<?php
// app/Livewire/SuppliersManager.php

namespace App\Livewire;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class SuppliersManager extends Component
{
    use WithFileUploads, WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false; // Nuevo modal de eliminación
    
    // Propiedades del formulario
    public $supplierId;
    public $nombre;
    public $descripcion;
    public $imagen;
    public $imagenTemporal;
    public $nit;
    public $movil;
    public $fijo;
    public $email;
    public $direccion;
    
    // Para el modal de eliminación
    public $supplierToDelete;
    
    public $search = '';
    
    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'nombre'    => 'required|string|max:255',
        'nit'       => 'required|string|max:255',
        'movil'     => 'required|string|max:20',
        'fijo'      => 'nullable|string|max:20',
        'email'     => 'required|email|max:255',
        'direccion' => 'required|string',
        'descripcion' => 'nullable|string',
        'imagen'    => 'nullable|string',
    ];

    protected $messages = [
        'nombre.required' => 'El nombre es obligatorio',
        'nit.required' => 'El NIT es obligatorio',
        'movil.required' => 'El móvil es obligatorio',
        'email.required' => 'El correo es obligatorio',
        'email.email' => 'Debe ser un correo válido',
        'direccion.required' => 'La dirección es obligatoria',
        'imagenTemporal.image' => 'El archivo debe ser una imagen',
        'imagenTemporal.max' => 'La imagen no debe pesar más de 2MB'
    ];

    public function render()
    {
        $suppliers = Supplier::active() // Solo activos (estado = 1)
            ->when($this->search, function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                      ->orWhere('nit', 'like', '%' . $this->search . '%')
                      ->orWhere('movil', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.suppliers-manager', compact('suppliers'));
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

    public function openEditModal($supplierId)
    {
        $this->resetForm();
        $supplier = Supplier::findOrFail($supplierId);
        
        $this->supplierId = $supplier->id;
        $this->nombre = $supplier->nombre;
        $this->descripcion = $supplier->descripcion;
        $this->imagen = $supplier->imagen;
        $this->nit = $supplier->nit;
        $this->movil = $supplier->movil;
        $this->fijo = $supplier->fijo;
        $this->email = $supplier->email;
        $this->direccion = $supplier->direccion;
        
        $this->showEditModal = true;
    }

    public function openViewModal($supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        
        $this->supplierId = $supplier->id;
        $this->nombre = $supplier->nombre;
        $this->descripcion = $supplier->descripcion;
        $this->imagen = $supplier->imagen;
        $this->nit = $supplier->nit;
        $this->movil = $supplier->movil;
        $this->fijo = $supplier->fijo;
        $this->email = $supplier->email;
        $this->direccion = $supplier->direccion;
        
        $this->showViewModal = true;
    }

    // Nuevo método para abrir modal de eliminación
    public function openDeleteModal($supplierId)
    {
        $this->supplierToDelete = Supplier::findOrFail($supplierId);
        $this->showDeleteModal = true;
    }

    public function store()
    {
        $this->validate();
        
        $imagePath = null;
        if ($this->imagenTemporal) {
            $imagePath = $this->imagenTemporal->store('suppliers', 'public');
        }

        Supplier::create([
            'nombre'    => $this->nombre,
            'nit'       => $this->nit,
            'movil'     => $this->movil,
            'fijo'      => $this->fijo,
            'email'     => $this->email,
            'direccion' => $this->direccion,
            'descripcion' => $this->descripcion,
            'imagen'    => $imagePath,
            'estado'    => 1,
        ]);

        session()->flash('message', 'Proveedor creado exitosamente');
        $this->closeModals();
    }

    public function update()
    {
        $this->validate();

        $supplier = Supplier::findOrFail($this->supplierId);
        
        $imagePath = $supplier->imagen;
        
        if ($this->imagenTemporal) {
            // Eliminar imagen anterior si existe
            if ($supplier->imagen) {
                Storage::disk('public')->delete($supplier->imagen);
            }
            $imagePath = $this->imagenTemporal->store('suppliers', 'public');
        }

        $supplier->update([
            'nombre' => $this->nombre,
            'nit' => $this->nit,
            'movil' => $this->movil,
            'fijo' => $this->fijo,
            'email' => $this->email,
            'direccion' => $this->direccion,
            'descripcion' => $this->descripcion,
            'imagen' => $imagePath
        ]);

        session()->flash('message', 'Proveedor actualizado exitosamente');
        $this->closeModals();
    }

    // Método actualizado para eliminación con soft delete
    public function confirmDelete()
    {
        if ($this->supplierToDelete) {
            // Soft delete que automáticamente cambiará estado a 0
            $this->supplierToDelete->delete();
            
            session()->flash('message', 'Proveedor eliminado exitosamente');
            $this->closeModals();
        }
    }

    public function resetForm()
    {
        $this->supplierId = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->imagen = null;
        $this->imagenTemporal = null;
        $this->nit = '';
        $this->movil = '';
        $this->fijo = '';
        $this->email = '';
        $this->direccion = '';
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->supplierToDelete = null;
        $this->resetForm();
    }
}