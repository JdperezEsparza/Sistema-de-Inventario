{{-- resources/views/livewire/partials/product-view-modal.blade.php - ACTUALIZADO CON UBICACIONES --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles del Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <div class="modal-body">
                @php
                    $product = \App\Models\Product::with(['activeCategories', 'ubicacion'])->find($productId);
                @endphp
                
                @if($product)
                    <div class="row">
                        {{-- Columna izquierda - Imagen --}}
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <img src="{{ $product->imagen_url }}" 
                                     alt="{{ $product->nombre }}" 
                                     class="img-fluid rounded border shadow-sm"
                                     style="max-height: 300px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/300x300.png?text=Sin+Imagen'">
                            </div>
                        </div>

                        {{-- Columna derecha - Información --}}
                        <div class="col-md-8">
                            {{-- Nombre --}}
                            <div class="mb-3">
                                <h4 class="text-success mb-2">
                                    <i class="fas fa-tag me-2"></i>
                                    {{ $product->nombre }}
                                </h4>
                            </div>

                            {{-- Descripción --}}
                            @if($product->descripcion)
                                <div class="mb-3">
                                    <h6 class="text-muted mb-2">
                                        <i class="fas fa-align-left me-1"></i>
                                        Descripción
                                    </h6>
                                    <p class="text-secondary border-start border-info border-3 ps-3">
                                        {{ $product->descripcion }}
                                    </p>
                                </div>
                            @endif

                            {{-- Información adicional --}}
                            <div class="row mb-3">
                                {{-- Precio --}}
                                <div class="col-md-6">
                                    <div class="card border-success">
                                        <div class="card-body text-center">
                                            <h6 class="card-subtitle text-muted mb-2">
                                                <i class="fas fa-dollar-sign me-1"></i>
                                                Precio
                                            </h6>
                                            @if($product->precio)
                                                <h4 class="card-title text-success mb-0">
                                                    ${{ number_format($product->precio, 2) }}
                                                </h4>
                                            @else
                                                <span class="text-muted">No definido</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Stock --}}
                                <div class="col-md-6">
                                    <div class="card border-warning">
                                        <div class="card-body text-center">
                                            <h6 class="card-subtitle text-muted mb-2">
                                                <i class="fas fa-warehouse me-1"></i>
                                                Stock Disponible
                                            </h6>
                                            <h4 class="card-title mb-0">
                                                <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }} fs-5">
                                                    {{ $product->stock }}
                                                    {{ $product->stock == 1 ? 'unidad' : 'unidades' }}
                                                </span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- NUEVA: Ubicación --}}
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Ubicación
                                </h6>
                                @if($product->ubicacion)
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-info fs-6 px-3 py-2 me-3">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ $product->ubicacion->nombre }}
                                                </span>
                                                @if($product->ubicacion->descripcion)
                                                    <small class="text-muted">
                                                        {{ $product->ubicacion->descripcion }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-light border mb-0">
                                        <i class="fas fa-exclamation-circle text-muted me-2"></i>
                                        <span class="text-muted">Este producto no tiene una ubicación asignada</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Categorías --}}
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">
                                    <i class="fas fa-tags me-1"></i>
                                    Categorías
                                </h6>
                                @if($product->activeCategories->count() > 0)
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($product->activeCategories as $category)
                                            <span class="badge bg-primary fs-6 px-3 py-2">
                                                <i class="fas fa-tag me-1"></i>
                                                {{ $category->nombre }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ $product->activeCategories->count() }} 
                                        {{ $product->activeCategories->count() == 1 ? 'categoría asignada' : 'categorías asignadas' }}
                                    </small>
                                @else
                                    <div class="alert alert-light border mb-0">
                                        <i class="fas fa-exclamation-circle text-muted me-2"></i>
                                        <span class="text-muted">Este producto no tiene categorías asignadas</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Fechas --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Creado: {{ $product->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-edit me-1"></i>
                                        Actualizado: {{ $product->updated_at->format('d/m/Y H:i') }}
                                    </small>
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
            </div>
        </div>
    </div>
</div>

<style>
    .modal.show {
        display: block !important;
    }
    
    .badge {
        font-size: 0.9em;
    }
    
    .card {
        transition: transform 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .border-start {
        border-left-width: 4px !important;
    }
</style>