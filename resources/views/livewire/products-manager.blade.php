{{-- resources/views/livewire/products-manager.blade.php - ACTUALIZADO CON UBICACIONES --}}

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
    <div class="card bg-success text-white mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title mb-1">
                        <i class="fas fa-boxes me-2"></i>
                        Gestión de Productos
                    </h2>
                    <p class="card-text opacity-75 mb-0">Administra tu inventario de productos, categorías y ubicaciones</p>
                </div>
                <div class="col-md-4 text-end">
                    <button type="button" 
                            class="btn btn-light btn-lg"
                            wire:click="openCreateModal">
                        <i class="fas fa-plus me-2"></i>
                        Nuevo Producto
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros y Buscador --}}
    <div class="row mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" 
                       class="form-control form-control-lg"
                       placeholder="Buscar productos por nombre o descripción..."
                       wire:model.debounce.300ms="search">
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-filter"></i>
                </span>
                <select class="form-select form-select-lg" wire:model="categoryFilter">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->nombre }}</option>
                    @endforeach
                </select>
                @if($categoryFilter)
                    <button class="btn btn-outline-secondary" 
                            type="button" 
                            wire:click="clearCategoryFilter"
                            title="Limpiar filtro">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>

        {{-- NUEVO: Filtro de Ubicaciones --}}
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <select class="form-select form-select-lg" wire:model="ubicacionFilter">
                    <option value="">Todas las ubicaciones</option>
                    <option value="sin_ubicacion">Sin ubicación</option>
                    @foreach($ubicaciones as $ubicacion)
                        <option value="{{ $ubicacion->id }}">{{ $ubicacion->nombre }}</option>
                    @endforeach
                </select>
                @if($ubicacionFilter)
                    <button class="btn btn-outline-secondary" 
                            type="button" 
                            wire:click="clearUbicacionFilter"
                            title="Limpiar filtro">
                        <i class="fas fa-times"></i>
                    </button>
                @endif
            </div>
        </div>
        
        <div class="col-md-1 d-flex align-items-center">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                {{ $products->total() }} productos
            </small>
        </div>
    </div>

    {{-- Filtros activos --}}
    @if($search || $categoryFilter || $ubicacionFilter)
        <div class="mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small">
                    <i class="fas fa-filter me-1"></i>
                    Filtros activos:
                </span>
                
                @if($search)
                    <span class="badge bg-primary">
                        <i class="fas fa-search me-1"></i>
                        Búsqueda: "{{ $search }}"
                    </span>
                @endif
                
                @if($categoryFilter)
                    @php
                        $selectedCategory = $categories->find($categoryFilter);
                    @endphp
                    @if($selectedCategory)
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-tag me-1"></i>
                            {{ $selectedCategory->nombre }}
                        </span>
                    @endif
                @endif

                {{-- NUEVO: Mostrar filtro de ubicación activo --}}
                @if($ubicacionFilter)
                    @if($ubicacionFilter === 'sin_ubicacion')
                        <span class="badge bg-secondary">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            Sin ubicación
                        </span>
                    @else
                        @php
                            $selectedUbicacion = $ubicaciones->find($ubicacionFilter);
                        @endphp
                        @if($selectedUbicacion)
                            <span class="badge bg-info">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $selectedUbicacion->nombre }}
                            </span>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>
                Lista de Productos
            </h5>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col"><i class="fas fa-image me-1"></i> Imagen</th>
                        <th scope="col"><i class="fas fa-tag me-1"></i> Nombre</th>
                        <th scope="col"><i class="fas fa-tags me-1"></i> Categorías</th>
                        <th scope="col"><i class="fas fa-map-marker-alt me-1"></i> Ubicación</th> {{-- NUEVA COLUMNA --}}
                        <th scope="col"><i class="fas fa-align-left me-1"></i> Descripción</th>
                        <th scope="col"><i class="fas fa-dollar-sign me-1"></i> Precio</th>
                        <th scope="col"><i class="fas fa-warehouse me-1"></i> Stock</th>
                        <th scope="col" class="text-center"><i class="fas fa-cogs me-1"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            {{-- Imagen --}}
                            <td>
                                <img src="{{ $product->imagen_url }}" 
                                     alt="{{ $product->nombre }}" 
                                     class="rounded border"
                                     width="50" height="50"
                                     style="object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/50x50.png?text=Sin+Imagen'">
                            </td>

                            {{-- Nombre --}}
                            <td>
                                <div>
                                    <strong class="d-block">
                                        {{ $product->nombre }}
                                    </strong>
                                </div>
                            </td>

                            {{-- Categorías --}}
                            <td>
                                @if($product->activeCategories->count() > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($product->activeCategories->take(2) as $category)
                                            <span class="badge bg-primary small">
                                                {{ $category->nombre }}
                                            </span>
                                        @endforeach
                                        @if($product->activeCategories->count() > 2)
                                            <span class="badge bg-secondary small">
                                                +{{ $product->activeCategories->count() - 2 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">
                                        <i class="fas fa-minus me-1"></i>
                                        Sin categorías
                                    </span>
                                @endif
                            </td>

                            {{-- NUEVA: Columna de Ubicación --}}
                            <td>
                                @if($product->ubicacion)
                                    <span class="badge bg-info">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $product->ubicacion->nombre }}
                                    </span>
                                @else
                                    <span class="text-muted small">
                                        <i class="fas fa-minus me-1"></i>
                                        Sin ubicación
                                    </span>
                                @endif
                            </td>

                            {{-- Descripción --}}
                            <td>
                                <span class="text-muted">
                                    {{ Str::limit($product->descripcion, 30) ?: 'Sin descripción' }}
                                </span>
                            </td>

                            {{-- Precio --}}
                            <td>
                                @if($product->precio)
                                    <span class="fw-bold text-success">
                                        ${{ number_format($product->precio, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted">Sin precio</span>
                                @endif
                            </td>

                            {{-- Stock --}}
                            <td>
                                <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }} fs-6">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm"
                                            wire:click="openViewModal({{ $product->id }})"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm"
                                            wire:click="openEditModal({{ $product->id }})"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                            wire:click="openDeleteModal({{ $product->id }})"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5"> {{-- Cambiado de 7 a 8 columnas --}}
                                <div class="text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3 d-block opacity-50"></i>
                                    <h5>No se encontraron productos</h5>
                                    @if($search || $categoryFilter || $ubicacionFilter)
                                        <p class="mb-2">No hay productos que coincidan con los filtros aplicados</p>
                                        <button class="btn btn-outline-primary btn-sm" 
                                                wire:click="$set('search', ''); $set('categoryFilter', ''); $set('ubicacionFilter', '')">
                                            <i class="fas fa-times me-1"></i>
                                            Limpiar filtros
                                        </button>
                                    @else
                                        <p class="mb-0">Agrega tu primer producto usando el botón "Nuevo Producto"</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginación --}}
        @if($products->hasPages())
            <div class="card-footer bg-light">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- Modales --}}
    @if($showCreateModal)
        @include('livewire.partials.product-create-modal')
    @endif

    @if($showEditModal)
        @include('livewire.partials.product-edit-modal')
    @endif

    @if($showViewModal)
        @include('livewire.partials.product-view-modal')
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
                        @if($productToDelete)
                            <div class="mb-4">
                                <div class="position-relative d-inline-block mb-3">
                                    <img src="{{ $productToDelete->imagen_url }}" 
                                         alt="{{ $productToDelete->nombre }}" 
                                         class="img-thumbnail border border-danger" 
                                         style="width: 120px; height: 120px; object-fit: cover;"
                                         onerror="this.src='https://via.placeholder.com/120x120.png?text=Sin+Imagen'">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <i class="fas fa-trash fa-sm"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <h5 class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                ¿Estás seguro de eliminar este producto?
                            </h5>
                            
                            <div class="card border-danger mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-dark mb-2">
                                        <i class="fas fa-tag me-1 text-success"></i>
                                        {{ $productToDelete->nombre }}
                                    </h6>
                                    
                                    {{-- Categorías del producto a eliminar --}}
                                    @if($productToDelete->activeCategories->count() > 0)
                                        <div class="mb-2">
                                            <small class="text-muted d-block">Categorías:</small>
                                            <div class="d-flex flex-wrap gap-1 justify-content-center">
                                                @foreach($productToDelete->activeCategories as $category)
                                                    <span class="badge bg-primary small">{{ $category->nombre }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- NUEVO: Mostrar ubicación del producto a eliminar --}}
                                    @if($productToDelete->ubicacion)
                                        <div class="mb-2">
                                            <small class="text-muted d-block">Ubicación:</small>
                                            <span class="badge bg-info">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                {{ $productToDelete->ubicacion->nombre }}
                                            </span>
                                        </div>
                                    @endif
                                    
                                    @if($productToDelete->descripcion)
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-align-left me-1"></i>
                                            {{ Str::limit($productToDelete->descripcion, 80) }}
                                        </p>
                                    @endif
                                    
                                    <div class="row text-center">
                                        @if($productToDelete->precio)
                                            <div class="col-6">
                                                <small class="text-muted d-block">Precio</small>
                                                <strong class="text-success">
                                                    <i class="fas fa-dollar-sign me-1"></i>
                                                    ${{ number_format($productToDelete->precio, 2) }}
                                                </strong>
                                            </div>
                                        @endif
                                        
                                        <div class="col-{{ $productToDelete->precio ? '6' : '12' }}">
                                            <small class="text-muted d-block">Stock</small>
                                            <span class="badge {{ $productToDelete->stock > 10 ? 'bg-success' : ($productToDelete->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                                <i class="fas fa-warehouse me-1"></i>
                                                {{ $productToDelete->stock }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Advertencia:</strong> Esta acción eliminará el producto y sus relaciones con las categorías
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
                                Eliminar Producto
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
    
    .img-thumbnail {
        transition: all 0.3s ease;
    }
    
    .img-thumbnail:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .badge {
        font-size: 0.8em;
    }
    
    .badge.small {
        font-size: 0.7em;
    }
    </style>
</div>