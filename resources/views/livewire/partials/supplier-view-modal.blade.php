{{-- resources/views/livewire/partials/supplier-view-modal-bootstrap.blade.php --}}

<div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header text-dark bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles del Proveedor
                </h5>
                <button type="button" class="btn-close" wire:click="closeModals"></button>
            </div>

            <div class="modal-body">
                @if($supplierId)
                    @php
                        $supplier = \App\Models\Supplier::find($supplierId);
                    @endphp

                    @if($supplier)
                        <div class="row">
                            {{-- Imagen --}}
                            <div class="col-md-4 text-center mb-4">
                                @if($supplier->imagen)
                                    <img src="{{ Storage::url($supplier->imagen) }}" class="img-fluid rounded shadow border border-warning"
                                        style="max-height: 250px; object-fit: cover;" alt="{{ $supplier->nombre }}">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light rounded shadow border border-warning"
                                        style="height: 250px;">
                                        <div class="text-center">
                                            <i class="fas fa-building text-warning" style="font-size: 3rem;"></i>
                                            <p class="text-muted mt-2 mb-0">Sin imagen</p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Información --}}
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <h3 class="text-warning mb-2">
                                        <i class="fas fa-building me-2"></i>
                                        {{ $supplier->nombre }}
                                    </h3>
                                </div>

                                @if($supplier->descripcion)
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-2">
                                            <i class="fas fa-file-text me-2"></i>
                                            <strong>Descripción:</strong>
                                        </h6>
                                        <div class="p-3 bg-light rounded border-start border-warning border-3">
                                            <p class="mb-0">{{ $supplier->descripcion }}</p>
                                        </div>
                                    </div>
                                @endif

                                {{-- Información de contacto --}}
                                <div class="row mb-3">
                                    <div class="col-sm-6 mb-3">
                                        <div class="card border-info">
                                            <div class="card-body p-3">
                                                <h6 class="text-info mb-2">
                                                    <i class="fas fa-id-card me-2"></i>
                                                    NIT:
                                                </h6>
                                                <p class="mb-0 fw-bold">
                                                    {{ $supplier->nit }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <div class="card border-danger">
                                            <div class="card-body p-3">
                                                <h6 class="text-danger mb-2">
                                                    <i class="fas fa-envelope me-2"></i>
                                                    Email:
                                                </h6>
                                                <p class="mb-0 fw-bold">
                                                    <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                                        {{ $supplier->email }}
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Teléfonos --}}
                                <div class="row mb-3">
                                    <div class="col-sm-6 mb-3">
                                        <div class="card border-primary">
                                            <div class="card-body p-3">
                                                <h6 class="text-primary mb-2">
                                                    <i class="fas fa-mobile-alt me-2"></i>
                                                    Móvil:
                                                </h6>
                                                <p class="mb-0 fw-bold">
                                                    <a href="tel:{{ $supplier->movil }}" class="text-decoration-none">
                                                        {{ $supplier->movil }}
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <div class="card border-secondary">
                                            <div class="card-body p-3">
                                                <h6 class="text-secondary mb-2">
                                                    <i class="fas fa-phone me-2"></i>
                                                    Teléfono Fijo:
                                                </h6>
                                                <p class="mb-0 fw-bold">
                                                    @if($supplier->fijo)
                                                        <a href="tel:{{ $supplier->fijo }}" class="text-decoration-none">
                                                            {{ $supplier->fijo }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">No especificado</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Dirección --}}
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <div class="card border-warning">
                                            <div class="card-body p-3">
                                                <h6 class="text-warning mb-2">
                                                    <i class="fas fa-map-marker-alt me-2"></i>
                                                    Dirección:
                                                </h6>
                                                <p class="mb-0 fw-bold">
                                                    {{ $supplier->direccion ?: 'No especificada' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Información adicional --}}
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-plus me-1"></i>
                                            Creado: {{ $supplier->created_at->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-edit me-1"></i>
                                            Actualizado: {{ $supplier->updated_at->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No se pudo cargar la información del proveedor.
                        </div>
                    @endif
                @endif
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" wire:click="closeModals">
                    <i class="fas fa-times me-1"></i>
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
    
    .bg-warning {
        background-color: #ffc107 !important;
    }
    
    .text-warning {
        color: #f57c00 !important;
    }
    
    .border-warning {
        border-color: #ffc107 !important;
    }
    
    .img-fluid {
        transition: transform 0.2s ease;
    }
    
    .img-fluid:hover {
        transform: scale(1.02);
    }
</style>