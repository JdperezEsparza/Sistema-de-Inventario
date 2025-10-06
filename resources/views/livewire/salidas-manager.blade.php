{{-- resources/views/livewire/salidas-manager.blade.php --}}

<div class="container-fluid">
    {{-- Mensajes Flash --}}
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="card bg-red text-white mb-4" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-arrow-up me-2"></i>
                        Gestión de Salidas
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra las salidas de productos del inventario</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nueva Salida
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
                       placeholder="Buscar por cliente, producto, cantidad u observación..."
                       wire:model.live="search">
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando {{ $salidas->count() }} de {{ $salidas->total() }} salidas
            </small>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Salidas
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-hashtag me-1"></i> ID</th>
                        <th scope="col"><i class="fas fa-user me-1"></i> Cliente</th>
                        <th scope="col"><i class="fas fa-box me-1"></i> Producto</th>
                        <th scope="col"><i class="fas fa-sort-numeric-down me-1"></i> Cantidad</th>
                        <th scope="col"><i class="fas fa-sticky-note me-1"></i> Observación</th>
                        <th scope="col"><i class="fas fa-file me-1"></i> Soporte</th>
                        <th scope="col"><i class="fas fa-calendar me-1"></i> Fecha</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salidas as $salida)
                        <tr>
                            {{-- ID --}}
                            <td>
                                <span class="badge bg-secondary fs-6">{{ $salida->id }}</span>
                            </td>

                            {{-- Cliente --}}
                            <td>
                                <div>
                                    <strong class="d-block text-red">
                                        {{ $salida->customer->firstname }} {{ $salida->customer->lastname ?? 'N/A' }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Producto --}}
                            <td>
                                <div>
                                    <strong class="d-block">
                                        {{ $salida->producto->nombre ?? 'N/A' }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Cantidad --}}
                            <td>
                                <span class="badge bg-red fs-6">
                                    <i class="fas fa-arrow-down me-1"></i>
                                    {{ number_format($salida->cantidad) }}
                                </span>
                            </td>

                            {{-- Observación --}}
                            <td>
                                @if($salida->observacion)
                                    <span class="text-muted">
                                        {{ Str::limit($salida->observacion, 50) }}
                                    </span>
                                @else
                                    <span class="text-muted">Sin observaciones</span>
                                @endif
                            </td>

                            {{-- Soporte --}}
                            <td class="text-center">
                                @if($salida->soporte)
                                    <a href="{{ Storage::url($salida->soporte) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="Ver archivo">
                                        <i class="fas fa-file"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Fecha --}}
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $salida->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $salida->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $salida->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $salida->id }})"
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
                                    <i class="fas fa-arrow-up fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron salidas</h5>
                                    @if($search)
                                        <p class="mb-0">Intenta cambiar los términos de búsqueda</p>
                                    @else
                                        <p class="mb-0">Registra tu primera salida usando el botón "Nueva Salida"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($salidas->hasPages())
            <div class="card-footer bg-light">
                {{ $salidas->links() }}
            </div>
        @endif
    </div>

    {{-- Modal para crear salida --}}
    @if($showCreateModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    
                    {{-- Header --}}
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                        <h5 class="modal-title">
                            <i class="fas fa-plus me-2"></i>
                            Nueva Salida
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
                    </div>
                    
                    {{-- Formulario --}}
                    <form wire:submit.prevent="store">
                        <div class="modal-body">
                            <div class="row">
                                {{-- Cliente --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-user me-1 text-red"></i>
                                            <strong>Cliente *</strong>
                                        </label>
                                        <select wire:model="id_customers" 
                                                class="form-select @error('id_customers') is-invalid @enderror">
                                            <option value="">Seleccione un cliente</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->firstname }} {{ $customer->lastname }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_customers') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Producto --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-box me-1 text-success"></i>
                                            <strong>Producto *</strong>
                                        </label>
                                        <select wire:model="id_productos" 
                                                class="form-select @error('id_productos') is-invalid @enderror">
                                            <option value="">Seleccione un producto</option>
                                            @foreach($productos as $producto)
                                                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_productos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Cantidad --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-sort-numeric-down me-1 text-primary"></i>
                                            <strong>Cantidad *</strong>
                                        </label>
                                        <input type="number" 
                                               wire:model="cantidad" 
                                               class="form-control @error('cantidad') is-invalid @enderror" 
                                               min="1"
                                               placeholder="Ingrese la cantidad">
                                        @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Soporte --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-file me-1 text-info"></i>
                                            Soporte (Opcional)
                                        </label>
                                        <input type="file" 
                                               wire:model="soporteTemporal" 
                                               class="form-control @error('soporteTemporal') is-invalid @enderror">
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            PDF, imágenes o documentos Word. Máximo 5MB
                                        </div>
                                        @error('soporteTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Observación --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-sticky-note me-1 text-warning"></i>
                                    Observación
                                </label>
                                <textarea wire:model="observacion" 
                                          class="form-control @error('observacion') is-invalid @enderror" 
                                          rows="3" 
                                          maxlength="1000"
                                          placeholder="Agregue cualquier observación relevante..."></textarea>
                                @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Advertencia:</strong> La salida se registrará y reducirá automáticamente el stock del producto.
                            </div>
                        </div>
                        
                        {{-- Footer --}}
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" wire:click="closeModals">
                                <i class="fas fa-times me-1"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-red">
                                <i class="fas fa-save me-1"></i>
                                Guardar Salida
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Incluir modales existentes --}}
    @if($showEditModal)
        @include('livewire.partials.salidas-edit-modal')
    @endif
    
    @if($showViewModal)
        @include('livewire.partials.salidas-view-modal')
    @endif
    
    @if($showDeleteModal)
        @include('livewire.partials.salidas-delete-modal')
    @endif

    {{-- Loading sutil --}}
    <div wire:loading.flex class="position-fixed top-0 end-0 m-3" style="z-index: 1060;">
        <div class="spinner-border spinner-border-sm text-danger" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <style>
    .table td {
        vertical-align: middle;
    }

    .btn-group .btn {
        margin: 0 1px;
    }

    .badge {
        font-size: 0.9em;
    }

    .modal.show {
        display: block !important;
    }

    .bg-red {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%) !important;
    }

    .btn-red {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        border-color: #dc3545;
        color: white;
    }

    .btn-red:hover {
        background: linear-gradient(135deg, #c82333 0%, #d62c1a 100%);
        border-color: #c82333;
        color: white;
    }

    .text-red {
        color: #dc3545 !important;
    }

    .alert {
        z-index: 99999 !important;
        position: relative !important;
    }
    </style>
</div>