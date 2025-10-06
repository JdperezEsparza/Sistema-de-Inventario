{{-- resources/views/livewire/ubicaciones-manager.blade.php --}}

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
    <div class="card bg-info text-white mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Gestión de Ubicaciones
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra las ubicaciones de tu inventario</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nueva Ubicación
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
                       placeholder="Buscar ubicaciones por nombre o descripción..."
                       wire:model.debounce.300ms="search">
            </div>
        </div>
        
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                {{ $ubicaciones->total() }} ubicaciones
            </small>
        </div>
    </div>

    {{-- Filtros activos --}}
    @if($search)
        <div class="mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-filter me-1"></i>
                    Filtros activos:
                </span>
                
                <span class="badge bg-primary">
                    <i class="fas fa-search me-1"></i>
                    Búsqueda: "{{ $search }}"
                </span>
            </div>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Ubicaciones
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-map-marker-alt me-1"></i> Nombre</th>
                        <th scope="col"><i class="fas fa-align-left me-1"></i> Descripción</th>
                        <th scope="col"><i class="fas fa-boxes me-1"></i> Productos</th>
                        <th scope="col"><i class="fas fa-calendar me-1"></i> Creada</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ubicaciones as $ubicacion)
                        <tr>
                            {{-- Nombre --}}
                            <td>
                                <div>
                                    <strong class="d-block text-info">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        {{ $ubicacion->nombre }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Descripción --}}
                            <td>
                                <span class="text-muted">
                                    {{ $ubicacion->descripcion ? Str::limit($ubicacion->descripcion, 50) : 'Sin descripción' }}
                                </span>
                            </td>

                            {{-- Productos --}}
                            <td>
                                <span class="badge {{ $ubicacion->active_products_count > 0 ? 'bg-success' : 'bg-secondary' }} fs-6">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $ubicacion->active_products_count }} 
                                    {{ $ubicacion->active_products_count == 1 ? 'producto' : 'productos' }}
                                </span>
                            </td>

                            {{-- Fecha de creación --}}
                            <td>
                                <small class="text-muted">
                                    {{ $ubicacion->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $ubicacion->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $ubicacion->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $ubicacion->id }})"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-map-marker-alt fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron ubicaciones</h5>
                                    @if($search)
                                        <p class="mb-2">No hay ubicaciones que coincidan con los filtros aplicados</p>
                                        <button class="btn btn-outline-primary btn-sm" 
                                                wire:click="$set('search', '')">
                                            <i class="fas fa-times me-1"></i>
                                            Limpiar búsqueda
                                        </button>
                                    @else
                                        <p class="mb-0">Agrega tu primera ubicación usando el botón "Nueva Ubicación"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($ubicaciones->hasPages())
            <div class="card-footer bg-light">
                {{ $ubicaciones->links() }}
            </div>
        @endif
    </div>

    {{-- Modales --}}
    @if($showCreateModal)
        @include('livewire.partials.ubicacion-create-modal')
    @endif

    @if($showEditModal)
        @include('livewire.partials.ubicacion-edit-modal')
    @endif

    @if($showViewModal)
        @include('livewire.partials.ubicacion-view-modal')
    @endif

    @if($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Confirmar Eliminación
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeDeleteModal"></button>
                    </div>
                    
                    <div class="modal-body text-center">
                        @if($ubicacionToDelete)
                            <div class="mb-4">
                                <div class="position-relative d-inline-block mb-3">
                                    <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center border border-danger" 
                                         style="width: 120px; height: 120px;">
                                        <i class="fas fa-map-marker-alt fa-3x"></i>
                                    </div>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <i class="fas fa-trash fa-sm"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <h5 class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                ¿Estás seguro de eliminar esta ubicación?
                            </h5>
                            
                            <div class="card border-danger mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-dark mb-2">
                                        <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                        {{ $ubicacionToDelete->nombre }}
                                    </h6>
                                    
                                    @if($ubicacionToDelete->descripcion)
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-align-left me-1"></i>
                                            {{ $ubicacionToDelete->descripcion }}
                                        </p>
                                    @endif
                                    
                                    <div class="text-center">
                                        <span class="badge {{ $ubicacionToDelete->active_products_count > 0 ? 'bg-warning' : 'bg-secondary' }}">
                                            <i class="fas fa-boxes me-1"></i>
                                            {{ $ubicacionToDelete->active_products_count }} 
                                            {{ $ubicacionToDelete->active_products_count == 1 ? 'producto' : 'productos' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            @if($ubicacionToDelete->active_products_count > 0)
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Advertencia:</strong> Esta ubicación tiene {{ $ubicacionToDelete->active_products_count }} 
                                    {{ $ubicacionToDelete->active_products_count == 1 ? 'producto asignado' : 'productos asignados' }}.
                                    Al eliminarla, los productos quedarán sin ubicación asignada.
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Esta ubicación no tiene productos asignados.
                                </div>
                            @endif
                        @endif
                    </div>
                    
                    <div class="modal-footer bg-light justify-content-center">
                        <button type="button" class="btn btn-secondary btn-lg me-2" wire:click="closeDeleteModal">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button type="button" 
                                class="btn btn-danger btn-lg" 
                                wire:click="confirmDelete"
                                wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="confirmDelete">
                                <i class="fas fa-trash me-2"></i>
                                Eliminar Ubicación
                            </span>
                            <span wire:loading wire:target="confirmDelete">
                                <i class="fas fa-spinner fa-spin me-2"></i>
                                Eliminando...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .modal.show {
            display: block !important;
        }
        
        .badge {
            font-size: 0.8em;
        }
    </style>
</div>