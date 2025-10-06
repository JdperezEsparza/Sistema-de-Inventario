{{-- resources/views/livewire/customers-manager.blade.php --}}

<div class="container-fluid">
    {{-- Mensajes Flash --}}
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="card bg-primary text-white mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-users me-2"></i>
                        Gestión de Clientes
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra tu cartera de clientes</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nuevo Cliente
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" 
                       class="form-control form-control-lg"
                       placeholder="Buscar clientes por nombre, CC, email, móvil o dirección..."
                       wire:model.debounce.300ms="search">
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando clientes activos
            </small>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Clientes
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-image me-1"></i> Imagen</th>
                        <th scope="col"><i class="fas fa-user me-1"></i> Nombre</th>
                        <th scope="col"><i class="fas fa-id-card me-1"></i> CC</th>
                        <th scope="col"><i class="fas fa-envelope me-1"></i> Email</th>
                        <th scope="col"><i class="fas fa-mobile-alt me-1"></i> Móvil</th>
                        <th scope="col"><i class="fas fa-phone me-1"></i> Fijo</th>
                        <th scope="col"><i class="fas fa-map-marker-alt me-1"></i> Dirección</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            {{-- Imagen --}}
                            <td>
                                <img src="{{ $customer->imagen_url }}" 
                                     alt="{{ $customer->firstname }} {{ $customer->lastname }}" 
                                     class="rounded-circle border"
                                     width="50" height="50"
                                     style="object-fit: cover;">
                            </td>

                            {{-- Nombre completo + notas --}}
                            <td>
                                <div>
                                    <strong class="d-block">
                                        {{ $customer->firstname }} {{ $customer->lastname }}
                                    </strong>
                                    @if($customer->notas)
                                        <small class="text-muted">
                                            {{ Str::limit($customer->notas, 30) }}
                                        </small>
                                    @endif
                                </div>
                            </td>

                            {{-- CC --}}
                            <td>
                                <span class="fw-bold text-primary">{{ $customer->cc }}</span>
                            </td>

                            {{-- Email --}}
                            <td>
                                <a href="mailto:{{ $customer->email }}" class="text-decoration-none">
                                    <i class="fas fa-envelope text-danger me-1"></i>
                                    {{ $customer->email }}
                                </a>
                            </td>

                            {{-- Móvil --}}
                            <td>
                                <a href="tel:{{ $customer->movil }}" class="text-decoration-none">
                                    <i class="fas fa-mobile-alt text-success me-1"></i>
                                    {{ $customer->movil }}
                                </a>
                            </td>

                            {{-- Fijo --}}
                            <td>
                                @if($customer->fijo)
                                    <a href="tel:{{ $customer->fijo }}" class="text-decoration-none">
                                        <i class="fas fa-phone text-secondary me-1"></i>
                                        {{ $customer->fijo }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Dirección --}}
                            <td>
                                <span class="text-muted">
                                    <i class="fas fa-map-marker-alt text-warning me-1"></i>
                                    {{ Str::limit($customer->direccion, 25) }}
                                </span>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $customer->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $customer->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="confirmDelete({{ $customer->id }})"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron clientes</h5>
                                    @if($search)
                                        <p class="mb-0">Intenta cambiar los términos de búsqueda</p>
                                    @else
                                        <p class="mb-0">Agrega tu primer cliente usando el botón "Nuevo Cliente"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($customers->hasPages())
            <div class="card-footer bg-light">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

    {{-- Modales --}}
    @if($showCreateModal)
        @include('livewire.partials.customer-create-modal')
    @endif

    @if($showEditModal)
        @include('livewire.partials.customer-edit-modal')
    @endif

    @if($showViewModal)
        @include('livewire.partials.customer-view-modal')
    @endif

    {{-- Modal de Confirmación de Eliminación --}}
    @if($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Confirmar Eliminación
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="cancelDelete"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                        </div>
                        <h6>¿Estás seguro de eliminar el cliente?</h6>
                        <p class="text-muted mb-0">
                            <strong>{{ $customerToDeleteName }}</strong>
                        </p>
                        <small class="text-muted">Esta acción no se puede deshacer</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cancelDelete">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" wire:click="delete">
                            <i class="fas fa-trash me-2"></i>
                            Eliminar Cliente
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>