{{-- resources/views/livewire/entradas-manager.blade.php --}}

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
    <div class="card bg-purple text-white mb-4" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-arrow-down me-2"></i>
                        Gestión de Entradas
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra las entradas de productos al inventario</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nueva Entrada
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
                       placeholder="Buscar por proveedor, producto, cantidad u observación..."
                       wire:model.live="search">
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando {{ $entradas->count() }} de {{ $entradas->total() }} entradas
            </small>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Entradas
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-hashtag me-1"></i> ID</th>
                        <th scope="col"><i class="fas fa-truck me-1"></i> Proveedor</th>
                        <th scope="col"><i class="fas fa-box me-1"></i> Producto</th>
                        <th scope="col"><i class="fas fa-sort-numeric-up me-1"></i> Cantidad</th>
                        <th scope="col"><i class="fas fa-sticky-note me-1"></i> Observación</th>
                        <th scope="col"><i class="fas fa-file me-1"></i> Soporte</th>
                        <th scope="col"><i class="fas fa-calendar me-1"></i> Fecha</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entradas as $entrada)
                        <tr>
                            {{-- ID --}}
                            <td>
                                <span class="badge bg-secondary fs-6">{{ $entrada->id }}</span>
                            </td>

                            {{-- Proveedor --}}
                            <td>
                                <div>
                                    <strong class="d-block text-purple">
                                        {{ $entrada->proveedor->nombre ?? 'N/A' }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Producto --}}
                            <td>
                                <div>
                                    <strong class="d-block">
                                        {{ $entrada->producto->nombre ?? 'N/A' }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Cantidad --}}
                            <td>
                                <span class="badge bg-purple fs-6">
                                    <i class="fas fa-arrow-up me-1"></i>
                                    {{ number_format($entrada->cantidad) }}
                                </span>
                            </td>

                            {{-- Observación --}}
                            <td>
                                @if($entrada->observacion)
                                    <span class="text-muted">
                                        {{ Str::limit($entrada->observacion, 50) }}
                                    </span>
                                @else
                                    <span class="text-muted">Sin observaciones</span>
                                @endif
                            </td>

                            {{-- Soporte --}}
                            <td class="text-center">
                                @if($entrada->soporte)
                                    <a href="{{ Storage::url($entrada->soporte) }}" 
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
                                    {{ $entrada->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $entrada->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $entrada->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $entrada->id }})"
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
                                    <i class="fas fa-arrow-down fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron entradas</h5>
                                    @if($search)
                                        <p class="mb-0">Intenta cambiar los términos de búsqueda</p>
                                    @else
                                        <p class="mb-0">Registra tu primera entrada usando el botón "Nueva Entrada"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($entradas->hasPages())
            <div class="card-footer bg-light">
                {{ $entradas->links() }}
            </div>
        @endif
    </div>

    {{-- Modal para crear entrada --}}
    @if($showCreateModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    
                    {{-- Header --}}
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
                        <h5 class="modal-title">
                            <i class="fas fa-plus me-2"></i>
                            Nueva Entrada
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
                    </div>
                    
                    {{-- Formulario --}}
                    <form wire:submit.prevent="store">
                        <div class="modal-body">
                            <div class="row">
                                {{-- Proveedor --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-truck me-1 text-purple"></i>
                                            <strong>Proveedor *</strong>
                                        </label>
                                        <select wire:model="id_proveedores" 
                                                class="form-select @error('id_proveedores') is-invalid @enderror">
                                            <option value="">Seleccione un proveedor</option>
                                            @foreach($proveedores as $proveedor)
                                                <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_proveedores') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                                            <i class="fas fa-sort-numeric-up me-1 text-primary"></i>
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

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Información:</strong> La entrada se registrará y afectará automáticamente el stock del producto.
                            </div>
                        </div>
                        
                        {{-- Footer --}}
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" wire:click="closeModals">
                                <i class="fas fa-times me-1"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-purple">
                                <i class="fas fa-save me-1"></i>
                                Guardar Entrada
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Incluir modales existentes --}}
    @if($showEditModal)
        {{-- Modal de edición similar al de creación --}}
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
                        <h5 class="modal-title">
                            <i class="fas fa-edit me-2"></i>
                            Editar Entrada
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
                    </div>
                    <form wire:submit.prevent="update">
                        <div class="modal-body">
                            {{-- Contenido similar al modal de crear --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-truck me-1 text-purple"></i>
                                            <strong>Proveedor *</strong>
                                        </label>
                                        <select wire:model="id_proveedores" class="form-select @error('id_proveedores') is-invalid @enderror">
                                            <option value="">Seleccione un proveedor</option>
                                            @foreach($proveedores as $proveedor)
                                                <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                            @endforeach
                                        </select>
                                        @error('id_proveedores') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-box me-1 text-success"></i>
                                            <strong>Producto *</strong>
                                        </label>
                                        <select wire:model="id_productos" class="form-select @error('id_productos') is-invalid @enderror">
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
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-sort-numeric-up me-1 text-primary"></i>
                                            <strong>Cantidad *</strong>
                                        </label>
                                        <input type="number" wire:model="cantidad" class="form-control @error('cantidad') is-invalid @enderror" min="1">
                                        @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-file me-1 text-info"></i>
                                            Soporte (Opcional)
                                        </label>
                                        <input type="file" wire:model="soporteTemporal" class="form-control @error('soporteTemporal') is-invalid @enderror">
                                        @if($soporte)
                                            <small class="form-text text-info">
                                                Archivo actual: <a href="{{ Storage::url($soporte) }}" target="_blank">Ver archivo</a>
                                            </small>
                                        @endif
                                        @error('soporteTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-sticky-note me-1 text-warning"></i>
                                    Observación
                                </label>
                                <textarea wire:model="observacion" class="form-control @error('observacion') is-invalid @enderror" rows="3" maxlength="1000"></textarea>
                                @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" wire:click="closeModals">Cancelar</button>
                            <button type="submit" class="btn btn-purple">
                                <i class="fas fa-save me-1"></i>Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($showViewModal)
        {{-- Modal de vista --}}
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
                        <h5 class="modal-title">
                            <i class="fas fa-eye me-2"></i>
                            Detalles de la Entrada
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>ID:</strong> {{ $entradaId }}<br>
                                <strong>Proveedor:</strong> {{ $proveedores->find($id_proveedores)->nombre ?? 'N/A' }}<br>
                                <strong>Producto:</strong> {{ $productos->find($id_productos)->nombre ?? 'N/A' }}<br>
                            </div>
                            <div class="col-md-6">
                                <strong>Cantidad:</strong> {{ number_format($cantidad) }}<br>
                                @if($soporte)
                                    <strong>Soporte:</strong> 
                                    <a href="{{ Storage::url($soporte) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file me-1"></i>Ver archivo
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if($observacion)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <strong>Observación:</strong><br>
                                <p class="text-muted">{{ $observacion }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" wire:click="closeModals">Cerrar</button>
                        <button wire:click="openEditModal({{ $entradaId }})" class="btn btn-purple">
                            <i class="fas fa-edit me-1"></i>Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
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
                        <div class="mb-3">
                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                        </div>
                        <h6>¿Estás seguro de eliminar la entrada?</h6>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Advertencia:</strong> Esta acción también afectará el stock del producto asociado.
                        </div>
                        <small class="text-muted">Esta acción no se puede deshacer</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeDeleteModal">
                            <i class="fas fa-times me-2"></i>
                            Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" wire:click="confirmDelete">
                            <i class="fas fa-trash me-2"></i>
                            Eliminar Entrada
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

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

    .bg-purple {
        background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%) !important;
    }

    .btn-purple {
        background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);
        border-color: #6f42c1;
        color: white;
    }

    .btn-purple:hover {
        background: linear-gradient(135deg, #5a2d91 0%, #7c3aed 100%);
        border-color: #5a2d91;
        color: white;
    }

    .text-purple {
        color: #6f42c1 !important;
    }
    </style>
</div>