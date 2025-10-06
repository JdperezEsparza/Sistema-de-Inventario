{{-- resources/views/livewire/suppliers-manager.blade.php --}}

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
    <div class="card bg-warning text-dark mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-truck me-2"></i>
                        Gestión de Proveedores
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra tu red de proveedores</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-dark btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nuevo Proveedor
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
                       placeholder="Buscar proveedores por nombre, NIT, email o teléfono..."
                       wire:model.live="search">
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Mostrando {{ $suppliers->count() }} de {{ $suppliers->total() }} proveedores
            </small>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Proveedores
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-hashtag me-1"></i> ID</th>
                        <th scope="col"><i class="fas fa-image me-1"></i> Imagen</th>
                        <th scope="col"><i class="fas fa-building me-1"></i> Nombre</th>
                        <th scope="col"><i class="fas fa-id-card me-1"></i> NIT</th>
                        <th scope="col"><i class="fas fa-mobile-alt me-1"></i> Móvil</th>
                        <th scope="col"><i class="fas fa-phone me-1"></i> Fijo</th>
                        <th scope="col"><i class="fas fa-envelope me-1"></i> Email</th>
                        <th scope="col"><i class="fas fa-calendar me-1"></i> Fecha</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            {{-- ID --}}
                            <td>
                                <span class="badge bg-secondary fs-6">{{ $supplier->id }}</span>
                            </td>

                            {{-- Imagen --}}
                            <td>
                                @if($supplier->imagen)
                                    <img src="{{ Storage::url($supplier->imagen) }}" 
                                         alt="{{ $supplier->nombre }}" 
                                         class="rounded-circle border"
                                         width="50" height="50"
                                         style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-building text-muted"></i>
                                    </div>
                                @endif
                            </td>

                            {{-- Nombre --}}
                            <td>
                                <div>
                                    <strong class="d-block">
                                        {{ $supplier->nombre }}
                                    </strong>
                                </div>
                            </td>

                            {{-- NIT --}}
                            <td>
                                <span class="fw-bold text-warning">{{ $supplier->nit }}</span>
                            </td>

                            {{-- Móvil --}}
                            <td>
                                <a href="tel:{{ $supplier->movil }}" class="text-decoration-none">
                                    <i class="fas fa-mobile-alt text-primary me-1"></i>
                                    {{ $supplier->movil }}
                                </a>
                            </td>

                            {{-- Fijo --}}
                            <td>
                                @if($supplier->fijo)
                                    <a href="tel:{{ $supplier->fijo }}" class="text-decoration-none">
                                        <i class="fas fa-phone text-secondary me-1"></i>
                                        {{ $supplier->fijo }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Email --}}
                            <td>
                                <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                    <i class="fas fa-envelope text-danger me-1"></i>
                                    {{ Str::limit($supplier->email, 20) }}
                                </a>
                            </td>

                            {{-- Fecha --}}
                            <td>
                                <small class="text-muted">
                                    {{ $supplier->created_at->format('d/m/Y') }}
                                </small>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $supplier->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $supplier->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $supplier->id }})"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-truck fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron proveedores</h5>
                                    @if($search)
                                        <p class="mb-0">Intenta cambiar los términos de búsqueda</p>
                                    @else
                                        <p class="mb-0">Agrega tu primer proveedor usando el botón "Nuevo Proveedor"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($suppliers->hasPages())
            <div class="card-footer bg-light">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>

    {{-- Modal para crear proveedor --}}
    @if($showCreateModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    
                    {{-- Header --}}
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">
                            <i class="fas fa-plus me-2"></i>
                            Crear Nuevo Proveedor
                        </h5>
                        <button type="button" class="btn-close" wire:click="closeModals"></button>
                    </div>
                    
                    {{-- Formulario --}}
                    <form wire:submit.prevent="store">
                        <div class="modal-body">
                            <div class="row">
                                {{-- Nombre --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-building me-1 text-warning"></i>
                                            <strong>Nombre *</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nombre') is-invalid @enderror" 
                                               wire:model="nombre"
                                               placeholder="Ingresa el nombre del proveedor">
                                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- NIT --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-id-card me-1 text-info"></i>
                                            <strong>NIT *</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nit') is-invalid @enderror" 
                                               wire:model="nit"
                                               placeholder="Número de identificación tributaria">
                                        @error('nit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Móvil --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-mobile-alt me-1 text-primary"></i>
                                            <strong>Móvil *</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('movil') is-invalid @enderror" 
                                               wire:model="movil"
                                               placeholder="Número de celular">
                                        @error('movil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Fijo --}}
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-phone me-1 text-secondary"></i>
                                            Teléfono fijo
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('fijo') is-invalid @enderror" 
                                               wire:model="fijo"
                                               placeholder="Número fijo (opcional)">
                                        @error('fijo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-1 text-danger"></i>
                                    <strong>Email *</strong>
                                </label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       wire:model="email"
                                       placeholder="Correo electrónico de contacto">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Dirección --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt me-1 text-warning"></i>
                                    <strong>Dirección *</strong>
                                </label>
                                <input type="text" 
                                       class="form-control @error('direccion') is-invalid @enderror" 
                                       wire:model="direccion"
                                       placeholder="Dirección completa del proveedor">
                                @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Imagen --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-image me-1 text-primary"></i>
                                    Imagen
                                </label>
                                <input type="file" 
                                       class="form-control @error('imagenTemporal') is-invalid @enderror" 
                                       wire:model="imagenTemporal"
                                       accept="image/*">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB
                                </div>
                                @error('imagenTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Descripción --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-file-text me-1 text-secondary"></i>
                                    Descripción
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                          wire:model="descripcion"
                                          rows="4" 
                                          placeholder="Describe los productos o servicios que ofrece este proveedor..."></textarea>
                                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Vista previa de imagen --}}
                            @if($imagenTemporal)
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-eye me-1 text-success"></i>
                                        Vista previa:
                                    </label>
                                    <div class="text-center">
                                        <img src="{{ $imagenTemporal->temporaryUrl() }}" 
                                             class="img-thumbnail shadow"
                                             style="max-width: 200px; max-height: 200px; object-fit: cover;"
                                             alt="Vista previa">
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Footer --}}
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" wire:click="closeModals">
                                <i class="fas fa-times me-1"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="fas fa-save me-1"></i>
                                Guardar Proveedor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Incluir modales existentes --}}
    @if($showEditModal)
        @include('livewire.partials.supplier-edit-modal')
    @endif
    
    @if($showViewModal)
        @include('livewire.partials.supplier-view-modal')
    @endif
    
    @if($showDeleteModal)
        @include('livewire.partials.supplier-delete-modal')
    @endif

    {{-- Loading sutil --}}
    <div wire:loading.flex class="position-fixed top-0 end-0 m-3" style="z-index: 1060;">
        <div class="spinner-border spinner-border-sm text-warning" role="status">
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

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .text-warning {
        color: #f57c00 !important;
    }
    </style>
</div>