{{-- resources/views/livewire/partials/category-view-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white bg-primary">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles de la Categoría
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <div class="modal-body">
                @if($categoryId)
                    @php
                        $category = \App\Models\Category::with(['activeProducts'])->find($categoryId);
                    @endphp
                    
                    @if($category)
                        {{-- Header de la categoría --}}
                        <div class="card border-primary mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-tag fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h4 class="mb-1 text-primary">
                                            <i class="fas fa-tag me-2"></i>
                                            {{ $category->nombre }}
                                        </h4>
                                        <div class="text-muted">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Creada el {{ $category->created_at->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="col-auto text-center">
                                        <div class="badge bg-success fs-6 mb-1">
                                            <i class="fas fa-boxes me-1"></i>
                                            {{ $category->active_products_count }} productos
                                        </div>
                                        <div class="small text-muted">asociados</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Información detallada --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-light">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-info-circle me-2 text-primary"></i>
                                            Información General
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">ID</label>
                                            <div class="fw-bold">
                                                <span class="badge bg-primary fs-6">#{{ $category->id }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Estado</label>
                                            <div>
                                                <span class="badge bg-success fs-6">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    Activa
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Fecha de Creación</label>
                                            <div class="fw-bold">
                                                <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                                {{ $category->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                        
                                        @if($category->updated_at != $category->created_at)
                                            <div class="mb-0">
                                                <label class="form-label small text-muted">Última Actualización</label>
                                                <div class="fw-bold">
                                                    <i class="fas fa-clock me-1 text-warning"></i>
                                                    {{ $category->updated_at->format('d/m/Y H:i') }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-light">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-align-left me-2 text-primary"></i>
                                            Descripción
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        @if($category->descripcion)
                                            <p class="mb-0">{{ $category->descripcion }}</p>
                                        @else
                                            <div class="text-muted text-center py-3">
                                                <i class="fas fa-file-alt fa-2x mb-2 opacity-25"></i>
                                                <div>Sin descripción disponible</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Productos asociados --}}
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-boxes me-2 text-primary"></i>
                                    Productos Asociados ({{ $category->active_products_count }})
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($category->active_products_count > 0)
                                    <div class="row">
                                        @foreach($category->activeProducts()->take(6)->get() as $product)
                                            <div class="col-md-4 mb-3">
                                                <div class="card border-0 bg-light">
                                                    <div class="card-body p-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-3" 
                                                                 style="width: 40px; height: 40px;">
                                                                <i class="fas fa-box"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1">{{ $product->nombre }}</h6>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-cube me-1"></i>
                                                                    Producto activo
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    @if($category->active_products_count > 6)
                                        <div class="text-center mt-3">
                                            <small class="text-muted">
                                                <i class="fas fa-ellipsis-h me-1"></i>
                                                Y {{ $category->active_products_count - 6 }} productos más
                                            </small>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-boxes fa-3x mb-3 opacity-25"></i>
                                        <div>
                                            <h6>No hay productos asociados</h6>
                                            <p class="mb-0 small">Esta categoría aún no tiene productos asignados.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Estadísticas adicionales --}}
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="text-primary mb-2">
                                                    <i class="fas fa-tag fa-2x"></i>
                                                </div>
                                                <h5 class="mb-1">1</h5>
                                                <small class="text-muted">Categoría</small>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-success mb-2">
                                                    <i class="fas fa-boxes fa-2x"></i>
                                                </div>
                                                <h5 class="mb-1">{{ $category->active_products_count }}</h5>
                                                <small class="text-muted">Productos</small>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-primary mb-2">
                                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                                </div>
                                                <h5 class="mb-1">{{ $category->created_at->diffForHumans() }}</h5>
                                                <small class="text-muted">Antigüedad</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
            
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" wire:click="closeModals">
                    <i class="fas fa-times me-1"></i>
                    Cerrar
                </button>
                @if($categoryId)
                    <button type="button" class="btn btn-primary" wire:click="openEditModal({{ $categoryId }})">
                        <i class="fas fa-edit me-1"></i>
                        Editar Categoría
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
    
    .card-body {
        padding: 1.25rem;
    }
    
    .badge {
        font-size: 0.9em;
    }
</style>