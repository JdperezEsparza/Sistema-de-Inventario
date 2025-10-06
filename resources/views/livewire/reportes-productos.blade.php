{{-- resources/views/livewire/reportes-productos.blade.php --}}

<div>
    {{-- Header de acciones --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-0">
                        <i class="fas fa-warehouse me-1"></i>
                        Productos disponibles en inventario con stock mayor a 0
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm" wire:click="exportarExcel">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>
                    <button class="btn btn-danger btn-sm" wire:click="exportarPdf">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Mostrar mensaje de éxito/info --}}
    @if (session()->has('message'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tarjetas de estadísticas --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-boxes text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-1">Total Productos</h6>
                            <h4 class="text-primary mb-0">{{ number_format($totalProductos) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-warehouse text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-1">Stock Total</h6>
                            <h4 class="text-success mb-0">{{ number_format($stockTotal) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-dollar-sign text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-1">Valor Inventario</h6>
                            <h4 class="text-info mb-0">${{ number_format($valorTotalInventario, 2) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros de búsqueda --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                {{-- Búsqueda general --}}
                <div class="col-md-4">
                    <label for="search" class="form-label">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="ID, nombre, descripción, precio..."
                        >
                        @if($search)
                            <button class="btn btn-outline-secondary" type="button" wire:click="$set('search', '')">
                                <i class="fas fa-times"></i>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Filtro por categoría --}}
                <div class="col-md-3">
                    <label for="category" class="form-label">Categoría</label>
                    <select wire:model.live="categoryFilter" id="category" class="form-select">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro por ubicación --}}
                <div class="col-md-3">
                    <label for="ubicacion" class="form-label">Ubicación</label>
                    <select wire:model.live="ubicacionFilter" id="ubicacion" class="form-select">
                        <option value="">Todas las ubicaciones</option>
                        <option value="sin_ubicacion">Sin ubicación</option>
                        @foreach($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id }}">{{ $ubicacion->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Botones de acción --}}
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" wire:click="clearFilters" title="Limpiar filtros">
                            <i class="fas fa-broom"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabla de productos --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            {{-- Indicador de carga --}}
            <div wire:loading class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>

            {{-- Header de la tabla con ordenamiento --}}
            <div class="table-responsive" wire:loading.remove>
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>
                                <button class="btn btn-link p-0 text-decoration-none text-dark border-0" 
                                        wire:click="sortBy('id')">
                                    ID 
                                    @if($orderBy == 'id')
                                        <i class="fas fa-sort-{{ $orderDirection == 'asc' ? 'up' : 'down' }} text-primary"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </button>
                            </th>
                            <th>Imagen</th>
                            <th>
                                <button class="btn btn-link p-0 text-decoration-none text-dark border-0" 
                                        wire:click="sortBy('nombre')">
                                    Nombre 
                                    @if($orderBy == 'nombre')
                                        <i class="fas fa-sort-{{ $orderDirection == 'asc' ? 'up' : 'down' }} text-primary"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </button>
                            </th>
                            <th>Descripción</th>
                            <th>
                                <button class="btn btn-link p-0 text-decoration-none text-dark border-0" 
                                        wire:click="sortBy('precio')">
                                    Precio 
                                    @if($orderBy == 'precio')
                                        <i class="fas fa-sort-{{ $orderDirection == 'asc' ? 'up' : 'down' }} text-primary"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </button>
                            </th>
                            <th>
                                <button class="btn btn-link p-0 text-decoration-none text-dark border-0" 
                                        wire:click="sortBy('stock')">
                                    Stock 
                                    @if($orderBy == 'stock')
                                        <i class="fas fa-sort-{{ $orderDirection == 'asc' ? 'up' : 'down' }} text-primary"></i>
                                    @else
                                        <i class="fas fa-sort text-muted"></i>
                                    @endif
                                </button>
                            </th>
                            <th>Categorías</th>
                            <th>Ubicación</th>
                            <th>Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">#{{ $producto->id }}</span>
                                </td>
                                <td>
                                    <img src="{{ $producto->imagen_url }}" 
                                         alt="{{ $producto->nombre }}" 
                                         class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $producto->nombre }}</div>
                                </td>
                                <td>
                                    <div class="text-muted small" style="max-width: 200px;">
                                        {{ Str::limit($producto->descripcion ?? 'Sin descripción', 100) }}
                                    </div>
                                </td>
                                <td>
                                    @if($producto->precio)
                                        <span class="fw-semibold text-success">
                                            ${{ number_format($producto->precio, 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">Sin precio</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ number_format($producto->stock) }}</span>
                                </td>
                                <td>
                                    @if($producto->activeCategories->count() > 0)
                                        @foreach($producto->activeCategories->take(2) as $categoria)
                                            <span class="badge bg-secondary me-1">{{ $categoria->nombre }}</span>
                                        @endforeach
                                        @if($producto->activeCategories->count() > 2)
                                            <span class="badge bg-light text-dark">+{{ $producto->activeCategories->count() - 2 }}</span>
                                        @endif
                                    @else
                                        <span class="text-muted">Sin categoría</span>
                                    @endif
                                </td>
                                <td>
                                    @if($producto->ubicacion)
                                        <span class="badge bg-warning text-dark">{{ $producto->ubicacion->nombre }}</span>
                                    @else
                                        <span class="text-muted">Sin ubicación</span>
                                    @endif
                                </td>
                                <td>
                                    @if($producto->precio)
                                        <span class="fw-semibold text-primary">
                                            ${{ number_format($producto->precio * $producto->stock, 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No se encontraron productos con los filtros aplicados</p>
                                        @if($search || $categoryFilter || $ubicacionFilter)
                                            <button class="btn btn-outline-primary btn-sm" wire:click="clearFilters">
                                                <i class="fas fa-broom"></i> Limpiar filtros
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Paginación --}}
        @if($productos->hasPages())
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} 
                        de {{ $productos->total() }} productos
                    </div>
                    {{ $productos->links() }}
                </div>
            </div>
        @endif
    </div>

    {{-- Estilos adicionales --}}
    <style>
        .table th button {
            display: flex;
            align-items-center;
            justify-content: space-between;
            width: 100%;
            text-align: left;
        }

        .table th button:hover {
            color: var(--bs-primary) !important;
        }

        .img-thumbnail {
            border-radius: 8px;
        }

        .badge {
            font-size: 0.75em;
        }

        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .img-thumbnail {
                width: 35px !important;
                height: 35px !important;
            }
        }
    </style>
</div>