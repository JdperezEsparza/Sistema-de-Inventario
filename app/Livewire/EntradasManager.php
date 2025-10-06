<?php
// app/Livewire/EntradasManager.php

namespace App\Livewire;

use App\Models\Entrada;
use App\Models\Supplier;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class EntradasManager extends Component
{
    use WithFileUploads, WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;

    // Propiedades del formulario
    public $entradaId;
    public $entradaToDelete; // Para almacenar el ID de la entrada a eliminar
    public $id_proveedores;
    public $id_productos;
    public $cantidad;
    public $observacion;
    public $soporte;
    public $soporteTemporal;
    public $estado = true;

    public $search = '';

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'id_proveedores' => 'required|exists:suppliers,id',
        'id_productos' => 'required|exists:products,id',
        'cantidad' => 'required|integer|min:1',
        'observacion' => 'nullable|string|max:1000',
        'soporteTemporal' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
    ];

    protected $messages = [
        'id_proveedores.required' => 'El proveedor es obligatorio',
        'id_proveedores.exists' => 'El proveedor seleccionado no existe',
        'id_productos.required' => 'El producto es obligatorio',
        'id_productos.exists' => 'El producto seleccionado no existe',
        'cantidad.required' => 'La cantidad es obligatoria',
        'cantidad.integer' => 'La cantidad debe ser un número entero',
        'cantidad.min' => 'La cantidad debe ser mayor a 0',
        'observacion.max' => 'La observación no debe exceder los 1000 caracteres',
        'soporteTemporal.file' => 'El soporte debe ser un archivo',
        'soporteTemporal.mimes' => 'El soporte debe ser un archivo PDF, imagen o documento de Word',
        'soporteTemporal.max' => 'El archivo no debe pesar más de 5MB',
    ];

    public function render()
    {
        $entradas = Entrada::with(['proveedor', 'producto'])
            ->when($this->search, function ($query) {
                $query->whereHas('proveedor', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('producto', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                })
                ->orWhere('cantidad', 'like', '%' . $this->search . '%')
                ->orWhere('observacion', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $proveedores = Supplier::where('estado', 1)->get();
        $productos = Product::where('estado', 1)->get();

        return view('livewire.entradas-manager', compact('entradas', 'proveedores', 'productos'));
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

    public function openEditModal($entradaId)
    {
        $this->resetForm();
        $entrada = Entrada::findOrFail($entradaId);

        $this->entradaId = $entrada->id;
        $this->id_proveedores = $entrada->id_proveedores;
        $this->id_productos = $entrada->id_productos;
        $this->cantidad = $entrada->cantidad;
        $this->observacion = $entrada->observacion;
        $this->soporte = $entrada->soporte;
        $this->estado = $entrada->estado;

        $this->showEditModal = true;
    }

    public function openViewModal($entradaId)
    {
        $entrada = Entrada::with(['proveedor', 'producto'])->findOrFail($entradaId);

        $this->entradaId = $entrada->id;
        $this->id_proveedores = $entrada->id_proveedores;
        $this->id_productos = $entrada->id_productos;
        $this->cantidad = $entrada->cantidad;
        $this->observacion = $entrada->observacion;
        $this->soporte = $entrada->soporte;
        $this->estado = $entrada->estado;

        $this->showViewModal = true;
    }

    public function openDeleteModal($entradaId)
    {
        $this->entradaToDelete = $entradaId;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->entradaToDelete = null;
        $this->showDeleteModal = false;
    }

    public function confirmDelete()
    {
        if ($this->entradaToDelete) {
            $this->delete($this->entradaToDelete);
            $this->closeDeleteModal();
        }
    }

    public function store()
    {
        $this->validate();

        $soportePath = null;
        if ($this->soporteTemporal) {
            $filename = time() . '_' . $this->soporteTemporal->getClientOriginalName();
            $soportePath = $this->soporteTemporal->storeAs('soportes', $filename, 'public');
        }

        $entrada = Entrada::create([
            'id_proveedores' => $this->id_proveedores,
            'id_productos' => $this->id_productos,
            'cantidad' => $this->cantidad,
            'observacion' => $this->observacion,
            'soporte' => $soportePath,
            'estado' => true // Siempre se crea como activo
        ]);

        // Actualizar stock del producto
        $producto = Product::find($entrada->id_productos);
        $producto->increment('stock', $entrada->cantidad);

        $this->resetForm();
        $this->showCreateModal = false;

        session()->flash('message', 'Entrada creada exitosamente');
    }

    public function update()
    {
        $this->validate();

        $entrada = Entrada::findOrFail($this->entradaId);
        $cantidadAnterior = $entrada->cantidad;
        $productoAnterior = $entrada->id_productos;

        $soportePath = $entrada->soporte;

        if ($this->soporteTemporal) {
            // Eliminar archivo anterior si existe
            if ($entrada->soporte && Storage::disk('public')->exists($entrada->soporte)) {
                Storage::disk('public')->delete($entrada->soporte);
            }
            
            $filename = time() . '_' . $this->soporteTemporal->getClientOriginalName();
            $soportePath = $this->soporteTemporal->storeAs('soportes', $filename, 'public');
        }

        $entrada->update([
            'id_proveedores' => $this->id_proveedores,
            'id_productos' => $this->id_productos,
            'cantidad' => $this->cantidad,
            'observacion' => $this->observacion,
            'soporte' => $soportePath,
            'estado' => true // Siempre activo
        ]);

        // Actualizar stock del producto
        // Si cambió el producto o la cantidad, ajustar stock
        if ($productoAnterior != $entrada->id_productos || $cantidadAnterior != $entrada->cantidad) {
            // Revertir cantidad anterior del producto anterior
            $productoAnteriorModel = Product::find($productoAnterior);
            $productoAnteriorModel->decrement('stock', $cantidadAnterior);
            
            // Aplicar nueva cantidad al producto actual
            $producto = Product::find($entrada->id_productos);
            $producto->increment('stock', $entrada->cantidad);
        }

        $this->resetForm();
        $this->showEditModal = false;

        session()->flash('message', 'Entrada actualizada exitosamente');
    }

    public function delete($entradaId)
    {
        try {
            $entrada = Entrada::findOrFail($entradaId);
            
            // Si la entrada estaba activa, revertir el stock
            if ($entrada->estado) {
                $producto = Product::find($entrada->id_productos);
                if ($producto) {
                    $producto->decrement('stock', $entrada->cantidad);
                }
            }

            // Cambiar estado a 0 antes del soft delete
            $entrada->update(['estado' => 0]);

            // Realizar soft delete
            $entrada->delete();

            // Eliminar archivo de soporte si existe
            if ($entrada->soporte && Storage::disk('public')->exists($entrada->soporte)) {
                Storage::disk('public')->delete($entrada->soporte);
            }

            session()->flash('message', 'Entrada eliminada exitosamente');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar la entrada: ' . $e->getMessage());
        }
    }

    public function toggleEstado($entradaId)
    {
        $entrada = Entrada::findOrFail($entradaId);
        $nuevoEstado = !$entrada->estado;
        $producto = Product::find($entrada->id_productos);

        if ($nuevoEstado) {
            // Activar entrada: sumar al stock
            $producto->increment('stock', $entrada->cantidad);
        } else {
            // Desactivar entrada: restar del stock
            $producto->decrement('stock', $entrada->cantidad);
        }

        $entrada->update(['estado' => $nuevoEstado]);

        session()->flash('message', 'Estado actualizado exitosamente');
    }

    public function resetForm()
    {
        $this->entradaId = null;
        $this->id_proveedores = null;
        $this->id_productos = null;
        $this->cantidad = '';
        $this->observacion = '';
        $this->soporte = null;
        $this->soporteTemporal = null;
        $this->estado = true;
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->resetForm();
    }
}