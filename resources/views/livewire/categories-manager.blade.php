{{-- resources/views/livewire/categories-manager.blade.php --}}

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
                        <i class="fas fa-tags me-2"></i>
                        Gestión de Categorías
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra las categorías de tus productos</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nueva Categoría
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
                       placeholder="Buscar categorías por nombre o descripción..."
                       wire:model.debounce.300ms="search">
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando categorías
            </small>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Categorías
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" width="5%"><i class="fas fa-hashtag me-1"></i> ID</th>
                        <th scope="col" width="25%"><i class="fas fa-tag me-1"></i> Nombre</th>
                        <th scope="col" width="40%"><i class="fas fa-align-left me-1"></i> Descripción</th>
                        <th scope="col" width="15%"><i class="fas fa-boxes me-1"></i> Productos</th>
                        <th scope="col" width="15%" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            {{-- ID --}}
                            <td>
                                <span class="badge bg-primary fs-6">
                                    {{ $category->id }}
                                </span>
                            </td>

                            {{-- Nombre --}}
                            <td>
                                <div>
                                    <strong class="d-block text-primary">
                                        {{ $category->nombre }}
                                    </strong>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $category->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            </td>

                            {{-- Descripción --}}
                            <td>
                                <span class="text-muted">
                                    {{ Str::limit($category->descripcion, 60) ?: 'Sin descripción' }}
                                </span>
                            </td>

                            {{-- Productos --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="badge {{ $category->active_products_count > 0 ? 'bg-success' : 'bg-secondary' }} fs-6 me-2">
                                        {{ $category->active_products_count }}
                                    </span>
                                    <small class="text-muted">productos</small>
                                </div>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $category->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $category->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $category->id }})"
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
                                    <i class="fas fa-tags fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron categorías</h5>
                                    @if($search)
                                        <p class="mb-0">Intenta cambiar los términos de búsqueda</p>
                                    @else
                                        <p class="mb-0">Agrega tu primera categoría usando el botón "Nueva Categoría"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($categories->hasPages())
            <div class="card-footer bg-light">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    {{-- Modales --}}
    @if($showCreateModal)
        @include('livewire.partials.category-create-modal')
    @endif

    @if($showEditModal)
        @include('livewire.partials.category-edit-modal')
    @endif

    @if($showViewModal)
        @include('livewire.partials.category-view-modal')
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
                        @if($categoryToDelete)
                            <div class="mb-4">
                                <div class="position-relative d-inline-block mb-3">
                                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 120px; font-size: 3rem;">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <i class="fas fa-trash fa-sm"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <h5 class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                ¿Estás seguro de eliminar esta categoría?
                            </h5>
                            
                            <div class="card border-danger mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-dark mb-2">
                                        <i class="fas fa-tag me-1 text-primary"></i>
                                        {{ $categoryToDelete->nombre }}
                                    </h6>
                                    
                                    @if($categoryToDelete->descripcion)
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-align-left me-1"></i>
                                            {{ Str::limit($categoryToDelete->descripcion, 80) }}
                                        </p>
                                    @endif
                                    
                                    <div class="text-center">
                                        <small class="text-muted d-block">Productos asociados</small>
                                        <span class="badge {{ $categoryToDelete->active_products_count > 0 ? 'bg-warning' : 'bg-success' }} fs-6">
                                            <i class="fas fa-boxes me-1"></i>
                                            {{ $categoryToDelete->active_products_count }} productos
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            @if($categoryToDelete->active_products_count > 0)
                                <div class="alert alert-warning mb-3">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Atención:</strong> Esta categoría tiene {{ $categoryToDelete->active_products_count }} producto(s) asociado(s). Se eliminarán las relaciones.
                                </div>
                            @endif
                            
                            <div class="alert alert-danger mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Advertencia:</strong> Esta acción no se puede deshacer
                            </div>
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
                                Eliminar Categoría
                            </span>
                            <span wire:loading wire:target="confirmDelete">
                                <i class="fas fa-spinner fa-spin me-2"></i>
                                Eliminando...
                            </span>
                        </button>
                    </div>
                </</div>
            </div>
        </div>
    @endif

    <style>
        .modal.show {
            display: block !important;
        }
        
        .badge {
            font-size: 0.9em;
        }
        
        .btn-group .btn {
            margin: 0;
        }
        
        .table th {
            vertical-align: middle;
        }
        
        .table td {
            vertical-align: middle;
        }
    </style>
</div>