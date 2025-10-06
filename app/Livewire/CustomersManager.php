<?php
// app/Livewire/CustomersManager.php

namespace App\Livewire;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class CustomersManager extends Component
{
    use WithFileUploads, WithPagination;

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false; // Nuevo modal de confirmación

    // Propiedades del formulario
    public $customerId;
    public $firstname;
    public $lastname;
    public $cc;
    public $movil;
    public $fijo;
    public $email;
    public $direccion;
    public $imagen;
    public $imagenTemporal;
    public $notas;

    // Para el modal de eliminación
    public $customerToDelete = null;
    public $customerToDeleteName = '';

    public $search = '';

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'firstname' => 'required|string|max:255',
        'lastname'  => 'required|string|max:255',
        'cc'        => 'required|string|max:50|unique:customers,cc',
        'movil'     => 'required|string|max:20',
        'fijo'      => 'nullable|string|max:20',
        'email'     => 'required|email|max:255',
        'direccion' => 'required|string',
        'notas'     => 'nullable|string',
        'imagenTemporal' => 'nullable|image|max:2048'
    ];

    protected $messages = [
        'firstname.required' => 'El nombre es obligatorio',
        'lastname.required'  => 'El apellido es obligatorio',
        'cc.required'        => 'La cédula (CC) es obligatoria',
        'cc.unique'          => 'La cédula ya está registrada',
        'movil.required'     => 'El número de móvil es obligatorio',
        'email.required'     => 'El correo electrónico es obligatorio',
        'email.email'        => 'El correo electrónico debe tener un formato válido',
        'direccion.required' => 'La dirección es obligatoria',
        'imagenTemporal.image' => 'El archivo debe ser una imagen',
        'imagenTemporal.max'   => 'La imagen no debe pesar más de 2MB',
    ];

    public function render()
    {
        $customers = Customer::where('estado', 1)
            ->when($this->search, function ($query) {
                $query->where('firstname', 'like', '%' . $this->search . '%')
                      ->orWhere('lastname', 'like', '%' . $this->search . '%')
                      ->orWhere('cc', 'like', '%' . $this->search . '%')
                      ->orWhere('movil', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('direccion', 'like', '%' . $this->search . '%');
            })
            ->whereNull('deleted_at') // Excluir soft deleted
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.customers-manager', compact('customers'));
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

    public function openEditModal($customerId)
    {
        $this->resetForm();
        $customer = Customer::findOrFail($customerId);

        $this->customerId = $customer->id;
        $this->firstname = $customer->firstname;
        $this->lastname  = $customer->lastname;
        $this->cc        = $customer->cc;
        $this->movil     = $customer->movil;
        $this->fijo      = $customer->fijo;
        $this->email     = $customer->email;
        $this->direccion = $customer->direccion;
        $this->imagen    = $customer->imagen;
        $this->notas     = $customer->notas;

        $this->showEditModal = true;
    }

    public function openViewModal($customerId)
    {
        $customer = Customer::findOrFail($customerId);

        $this->customerId = $customer->id;
        $this->firstname  = $customer->firstname;
        $this->lastname   = $customer->lastname;
        $this->cc         = $customer->cc;
        $this->movil      = $customer->movil;
        $this->fijo       = $customer->fijo;
        $this->email      = $customer->email;
        $this->direccion  = $customer->direccion;
        $this->imagen     = $customer->imagen;
        $this->notas      = $customer->notas;

        $this->showViewModal = true;
    }

    public function confirmDelete($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $this->customerToDelete = $customerId;
        $this->customerToDeleteName = $customer->firstname . ' ' . $customer->lastname;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->customerToDelete) {
            $customer = Customer::findOrFail($this->customerToDelete);
            
            // Soft delete usando Laravel's SoftDeletes
            $customer->delete();
            
            // También actualizar el estado a 0 si quieres mantener ambos sistemas
            $customer->update(['estado' => 0]);

            $this->showDeleteModal = false;
            $this->customerToDelete = null;
            $this->customerToDeleteName = '';

            session()->flash('message', 'Cliente eliminado exitosamente');
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->customerToDelete = null;
        $this->customerToDeleteName = '';
    }

    public function store()
    {
        $this->validate();

        $imagePath = null;
        if ($this->imagenTemporal) {
            $imagePath = $this->imagenTemporal->store('customers', 'public');
        }

        Customer::create([
            'firstname' => $this->firstname,
            'lastname'  => $this->lastname,
            'cc'        => $this->cc,
            'movil'     => $this->movil,
            'fijo'      => $this->fijo,
            'email'     => $this->email,
            'direccion' => $this->direccion,
            'imagen'    => $imagePath,
            'notas'     => $this->notas,
            'estado'    => 1
        ]);

        $this->resetForm();
        $this->showCreateModal = false;

        session()->flash('message', 'Cliente creado exitosamente');
    }

    public function update()
    {
        $this->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'cc'        => 'required|string|max:50|unique:customers,cc,' . $this->customerId,
            'movil'     => 'required|string|max:20',
            'fijo'      => 'nullable|string|max:20',
            'email'     => 'required|email|max:255',
            'direccion' => 'required|string',
            'notas'     => 'nullable|string',
            'imagenTemporal' => 'nullable|image|max:2048'
        ]);

        $customer = Customer::findOrFail($this->customerId);

        $imagePath = $customer->imagen;

        if ($this->imagenTemporal) {
            if ($customer->imagen) {
                Storage::disk('public')->delete($customer->imagen);
            }
            $imagePath = $this->imagenTemporal->store('customers', 'public');
        }

        $customer->update([
            'firstname' => $this->firstname,
            'lastname'  => $this->lastname,
            'cc'        => $this->cc,
            'movil'     => $this->movil,
            'fijo'      => $this->fijo,
            'email'     => $this->email,
            'direccion' => $this->direccion,
            'imagen'    => $imagePath,
            'notas'     => $this->notas
        ]);

        $this->resetForm();
        $this->showEditModal = false;

        session()->flash('message', 'Cliente actualizado exitosamente');
    }

    public function resetForm()
    {
        $this->customerId = null;
        $this->firstname = '';
        $this->lastname = '';
        $this->cc = '';
        $this->movil = '';
        $this->fijo = '';
        $this->email = '';
        $this->direccion = '';
        $this->imagen = null;
        $this->imagenTemporal = null;
        $this->notas = '';
        $this->resetValidation();
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
        $this->customerToDelete = null;
        $this->customerToDeleteName = '';
    }
}