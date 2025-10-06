{{-- resources/views/livewire/partials/customer-view-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles del Cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>

            <div class="modal-body">
                <div class="row">
                    {{-- Imagen --}}
                    <div class="col-md-4 text-center mb-4">
                        @if($imagen)
                            <img src="{{ Storage::url($imagen) }}" 
                                 class="rounded-circle border border-primary shadow mb-3" 
                                 width="150" height="150" 
                                 style="object-fit: cover;" 
                                 alt="{{ $firstname }} {{ $lastname }}">
                        @else
                            <div class="text-primary mb-3">
                                <i class="fas fa-user-circle" style="font-size: 150px;"></i>
                            </div>
                        @endif
                        <h4 class="text-primary mb-1">{{ $firstname }} {{ $lastname }}</h4>
                        <p class="mb-0 text-muted">
                            <i class="fas fa-id-card me-1"></i>
                            CC: {{ $cc }}
                        </p>
                    </div>

                    {{-- Información --}}
                    <div class="col-md-8">
                        {{-- Email obligatorio --}}
                        <div class="mb-3">
                            <div class="card border-danger">
                                <div class="card-body p-3">
                                    <h6 class="text-danger mb-2">
                                        <i class="fas fa-envelope me-2"></i>
                                        Email:
                                    </h6>
                                    <p class="mb-0 fw-bold">
                                        <a href="mailto:{{ $email }}" class="text-decoration-none">
                                            {{ $email }}
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Teléfonos --}}
                        <div class="row mb-3">
                            {{-- Móvil obligatorio --}}
                            <div class="col-sm-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body p-3">
                                        <h6 class="text-success mb-2">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            Móvil:
                                        </h6>
                                        <p class="mb-0 fw-bold">
                                            <a href="tel:{{ $movil }}" class="text-decoration-none">
                                                {{ $movil }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Teléfono fijo opcional --}}
                            <div class="col-sm-6 mb-3">
                                <div class="card border-secondary">
                                    <div class="card-body p-3">
                                        <h6 class="text-secondary mb-2">
                                            <i class="fas fa-phone me-2"></i>
                                            Teléfono Fijo:
                                        </h6>
                                        <p class="mb-0 fw-bold">
                                            @if($fijo)
                                                <a href="tel:{{ $fijo }}" class="text-decoration-none">
                                                    {{ $fijo }}
                                                </a>
                                            @else
                                                <span class="text-muted">No especificado</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Dirección obligatoria --}}
                        <div class="mb-3">
                            <div class="card border-warning">
                                <div class="card-body p-3">
                                    <h6 class="text-warning mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        Dirección:
                                    </h6>
                                    <p class="mb-0 fw-bold">{{ $direccion }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Notas opcionales --}}
                        @if($notas)
                            <div class="mb-3">
                                <div class="card border-primary">
                                    <div class="card-body p-3">
                                        <h6 class="text-primary mb-2">
                                            <i class="fas fa-sticky-note me-2"></i>
                                            Notas:
                                        </h6>
                                        <div class="p-2 bg-light rounded border-start border-primary border-3">
                                            <p class="mb-0">{{ $notas }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Información adicional --}}
                        <div class="row">
                            <div class="col-sm-6 mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-plus me-1"></i>
                                    Cliente desde: {{ now()->format('d/m/Y') }}
                                </small>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-user-check me-1"></i>
                                    Estado: Activo
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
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
    
    .border-primary {
        border-color: #0d6efd !important;
    }
    
    .text-primary {
        color: #0d6efd !important;
    }
    
    .bg-primary {
        background-color: #0d6efd !important;
    }
    
    .img-thumbnail, .rounded-circle {
        transition: transform 0.2s ease;
    }
    
    .img-thumbnail:hover, .rounded-circle:hover {
        transform: scale(1.02);
    }
    
    .card-body {
        padding: 1rem;
    }
</style>