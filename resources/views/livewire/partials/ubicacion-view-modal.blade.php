{{-- resources/views/livewire/partials/ubicacion-view-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles de la Ubicación
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <div class="modal-body">
                @php
                    $ubicacion = \App\Models\Ubicacion::with('activeProducts.activeCategories')->find($ubicacionId);
                @endphp
                
                @if($ubicacion)
                    <div class="row">
                        {{-- Columna izquierda - Información de la ubicación --}}
                        <div class="col-md-4">
                            <div class="text-center mb-4">
                                <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg" 
                                     style="width: 120px; height: 120px;">
                                    <i class="fas fa-map-marker-alt fa-3x"></i>
                                </div>
                            </div>

                            {{-- Información básica --}}
                            <div class="card border-info mb-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Información General
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <h5 class="text-info mb-3">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        {{ $ubicacion->nombre }}
                                    </h5>
                                    
                                    @if($ubicacion->descripcion)
                                        <div class="mb-3">
                                            <h6 class="text-muted mb-2">
                                                <i class="fas fa-align-left me-1"></i>
                                                Descripción
                                            </h6>
                                            <p class="text-secondary border-start border-info border-3 ps-3 mb-0">
                                                {{ $ubicacion->descripcion }}
                                            </p>
                                        </div>
                                    @endif

                                    <div class="row text-center mt-3">
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <h4 class="text-info mb-1">{{ $ubicacion->active_products_count }}</h4>
                                                <small class="text-muted">
                                                    <i class="fas fa-boxes me-1"></i>
                                                    {{ $ubicacion->active_products_count == 1 ? 'Producto' : 'Productos' }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-light rounded p-2">
                                                <h4 class="text-info mb-1">
                                                    {{ $ubicacion->activeProducts->where('estado', 1)->count() }}
                                                </h4>
                                                <small class="text-muted">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    Activos
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Fechas --}}
                            <div class="card border-secondary">
                                <div class="card-body">
                                    <h6 class="card-title text-muted mb-3">
                                        <i class="fas fa-calendar me-2"></i>
                                        Información de Fechas
                                    </h6>
                                    <small class="text-muted d-block mb-2">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Creada: {{ $ubicacion->created_at->format('d/m/Y H:i') }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-calendar-edit me-1"></i>
                                        Actualizada: {{ $ubicacion->updated_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- Columna derecha - Productos en la ubicación --}}
                        <div class="col-md-8">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-boxes me-2"></i>
                                        Productos en esta Ubicación
                                        <span class="badge bg-light text-dark ms-2">
                                            {{ $ubicacion->active_products_count }}
                                        </span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($ubicacion->activeProducts->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th><i class="fas fa-image me-1"></i> Imagen</th>
                                                        <th><i class="fas fa-tag me-1"></i> Producto</th>
                                                        <th><i class="fas fa-tags me-1"></i> Categorías</th>
                                                        <th><i class="fas fa-dollar-sign me-1"></i> Precio</th>
                                                        <th><i class="fas fa-warehouse me-1"></i> Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($ubicacion->activeProducts->take(10) as $product)
                                                        <tr>
                                                            <td>
                                                                <img src="{{ $product->imagen_url }}" 
                                                                     alt="{{ $product->nombre }}" 
                                                                     class="rounded border"
                                                                     width="40" height="40"
                                                                     style="object-fit: cover;"
                                                                     onerror="this.src='https://via.placeholder.com/40x40.png?text=Sin+Imagen'">
                                                            </td>
                                                            <td>
                                                                <strong class="text-info">{{ $product->nombre }}</strong>
                                                                @if($product->descripcion)
                                                                    <br><small class="text-muted">{{ Str::limit($product->descripcion, 30) }}</small>
                                                                @endif
                                                            </td>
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
                                                                    <small class="text-muted">Sin categorías</small>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($product->precio)
                                                                    <strong class="text-success">${{ number_format($product->precio, 2) }}</strong>
                                                                @else
                                                                    <small class="text-muted">No definido</small>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                                                    {{ $product->stock }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        @if($ubicacion->activeProducts->count() > 10)
                                            <div class="text-center mt-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Mostrando los primeros 10 productos. Total: {{ $ubicacion->active_products_count }}
                                                </small>
                                            </div>
                                        @endif
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No hay productos en esta ubicación</h5>
                                            <p class="text-muted mb-0">
                                                Esta ubicación está disponible para asignar productos.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" wire:click="closeModals">
                    <i class="fas fa-times me-2"></i>
                    Cerrar
                </button>
                @if($ubicacionId)
                    <button type="button" class="btn btn-info" wire:click="openEditModal({{ $ubicacionId }})">
                        <i class="fas fa-edit me-1"></i>
                        Editar Ubicación
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .modal.show {
        display: block !important;
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    .border-start {
        border-left-width: 4px !important;
    }
    
    .card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
</style>