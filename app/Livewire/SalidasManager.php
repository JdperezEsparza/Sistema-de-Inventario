<?php
// app/Livewire/SalidasManager.php

namespace App\Livewire;

use App\Models\Salida;
use App\Models\Customer;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class SalidasManager extends Component
{
    use WithFileUploads, WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;

    // Propiedades del formulario
    public $salidaId;
    public $id_customers;
    public $id_productos;
    public $cantidad;
    public $observacion;
    public $soporte;
    public $soporteTemporal;
    public $estado = true;

    public $search = '';
    public $salidaToDelete;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'id_customers' => 'required|exists:customers,id',
        'id_productos' => 'required|exists:products,id',
        'cantidad' => 'required|integer|min:1',
        'observacion' => 'nullable|string|max:1000',
        'soporteTemporal' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        'estado' => 'required|boolean'
    ];

    protected $messages = [
        'id_customers.required' => 'El cliente es obligatorio',
        'id_customers.exists' => 'El cliente seleccionado no existe',
        'id_productos.required' => 'El producto es obligatorio',
        'id_productos.exists' => 'El producto seleccionado no existe',
        'cantidad.required' => 'La cantidad es obligatoria',
        'cantidad.integer' => 'La cantidad debe ser un número entero',
        'cantidad.min' => 'La cantidad debe ser mayor a 0',
        'observacion.max' => 'La observación no debe exceder los 1000 caracteres',
        'soporteTemporal.file' => 'El soporte debe ser un archivo',
        'soporteTemporal.mimes' => 'El soporte debe ser un archivo PDF, imagen o documento de Word',
        'soporteTemporal.max' => 'El archivo no debe pesar más de 5MB',
        'estado.required' => 'El estado es obligatorio',
        'estado.boolean' => 'El estado debe ser verdadero o falso',
    ];

    public function render()
    {
        $salidas = Salida::with(['customer', 'producto'])
            ->where('estado', true) // Solo mostrar salidas activas
            ->when($this->search, function ($query) {
                $query->whereHas('customer', function ($q) {
                    $q->where('firstname', 'like', '%' . $this->search . '%')
                      ->orWhere('lastname', 'like', '%' . $this->search . '%')
                      ->orWhere('cc', 'like', '%' . $this->search . '%');
                })
                ->orWhereHas('producto', function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%');
                })
                ->orWhere('cantidad', 'like', '%' . $this->search . '%')
                ->orWhere('observacion', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $customers = Customer::where('estado', 1)->get();
        $productos = Product::where('estado', 1)->get();

        return view('livewire.salidas-manager', compact('salidas', 'customers', 'productos'));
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

    public function openEditModal($salidaId)
    {
        $this->resetForm();
        $salida = Salida::findOrFail($salidaId);

        $this->salidaId = $salida->id;
        $this->id_customers = $salida->id_customers;
        $this->id_productos = $salida->id_productos;
        $this->cantidad = $salida->cantidad;
        $this->observacion = $salida->observacion;
        $this->soporte = $salida->soporte;
        $this->estado = $salida->estado;

        $this->showEditModal = true;
    }

    public function openViewModal($salidaId)
    {
        $salida = Salida::with(['customer', 'producto'])->findOrFail($salidaId);

        $this->salidaId = $salida->id;
        $this->id_customers = $salida->id_customers;
        $this->id_productos = $salida->id_productos;
        $this->cantidad = $salida->cantidad;
        $this->observacion = $salida->observacion;
        $this->soporte = $salida->soporte;
        $this->estado = $salida->estado;

        $this->showViewModal = true;
    }

    public function openDeleteModal($salidaId)
    {
        $this->salidaToDelete = $salidaId;
        $this->showDeleteModal = true;
    }

    public function store()
    {
        $this->validate();

        // Verificar que hay stock suficiente
        $producto = Product::find($this->id_productos);
        if ($this->estado && $producto->stock < $this->cantidad) {
            session()->flash('error', 'No hay suficiente stock disponible. Stock actual: ' . $producto->stock);
            return;
        }

        $soportePath = null;
        if ($this->soporteTemporal) {
            $filename = time() . '_' . $this->soporteTemporal->getClientOriginalName();
            $soportePath = $this->soporteTemporal->storeAs('soportes_salidas', $filename, 'public');
        }

        $salida = Salida::create([
            'id_customers' => $this->id_customers,
            'id_productos' => $this->id_productos,
            'cantidad' => $this->cantidad,
            'observacion' => $this->observacion,
            'soporte' => $soportePath,
            'estado' => $this->estado
        ]);

        // Actualizar stock del producto si la salida está activa
        if ($salida->estado) {
            $producto->decrement('stock', $salida->cantidad);
        }

        $this->resetForm();
        $this->showCreateModal = false;

        session()->flash('message', 'Salida creada exitosamente');
    }

    public function update()
    {
        $this->validate([
            'id_customers' => 'required|exists:customers,id',
            'id_productos' => 'required|exists:products,id',
            'cantidad' => 'required|integer|min:1',
            'observacion' => 'nullable|string|max:1000',
            'soporteTemporal' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'estado' => 'required|boolean'
        ]);

        $salida = Salida::findOrFail($this->salidaId);
        $cantidadAnterior = $salida->cantidad;
        $estadoAnterior = $salida->estado;

        // Verificar stock si se está activando o aumentando cantidad
        $producto = Product::find($this->id_productos);
        $diferenciaCantidad = $this->cantidad - $cantidadAnterior;
        
        if ($this->estado && (!$estadoAnterior || $diferenciaCantidad > 0)) {
            $stockNecesario = $estadoAnterior ? $diferenciaCantidad : $this->cantidad;
            if ($producto->stock < $stockNecesario) {
                session()->flash('error', 'No hay suficiente stock disponible. Stock actual: ' . $producto->stock);
                return;
            }
        }

        $soportePath = $salida->soporte;

        if ($this->soporteTemporal) {
            // Eliminar archivo anterior si existe
            if ($salida->soporte && Storage::disk('public')->exists($salida->soporte)) {
                Storage::disk('public')->delete($salida->soporte);
            }
            
            $filename = time() . '_' . $this->soporteTemporal->getClientOriginalName();
            $soportePath = $this->soporteTemporal->storeAs('soportes_salidas', $filename, 'public');
        }

        $salida->update([
            'id_customers' => $this->id_customers,
            'id_productos' => $this->id_productos,
            'cantidad' => $this->cantidad,
            'observacion' => $this->observacion,
            'soporte' => $soportePath,
            'estado' => $this->estado
        ]);

        // Actualizar stock del producto
        if ($estadoAnterior != $salida->estado || $cantidadAnterior != $salida->cantidad) {
            // Revertir cantidad anterior si estaba activa
            if ($estadoAnterior) {
                $producto->increment('stock', $cantidadAnterior);
            }
            
            // Aplicar nueva cantidad si está activa
            if ($salida->estado) {
                $producto->decrement('stock', $salida->cantidad);
            }
        }

        $this->resetForm();
        $this->showEditModal = false;

        session()->flash('message', 'Salida actualizada exitosamente');
    }

    public function confirmDelete()
    {
        $salida = Salida::findOrFail($this->salidaToDelete);
        
        // Si la salida estaba activa, revertir el stock
        if ($salida->estado) {
            $producto = Product::find($salida->id_productos);
            $producto->increment('stock', $salida->cantidad);
        }

        // Soft delete - esto automáticamente cambiará el estado a 0
        $salida->delete();

        $this->showDeleteModal = false;
        $this->salidaToDelete = null;

        session()->flash('message', 'Salida eliminada exitosamente');
    }

    public function resetForm()
    {
        $this->salidaId = null;
        $this->id_customers = null;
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
        $this->showDeleteModal = false;
        $this->salidaToDelete = null;
        $this->resetForm();
    }
}