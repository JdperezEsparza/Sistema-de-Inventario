{{-- resources/views/livewire/partials/supplier-delete-modal.blade.php --}}

<div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <div class="modal-body text-center">
                @if($supplierToDelete)
                    <div class="mb-4">
                        <div class="position-relative d-inline-block mb-3">
                            @if($supplierToDelete->imagen)
                                <img src="{{ Storage::url($supplierToDelete->imagen) }}" 
                                     alt="{{ $supplierToDelete->nombre }}" 
                                     class="img-thumbnail border border-danger" 
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light border border-danger d-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px;">
                                    <i class="fas fa-building text-warning" style="font-size: 2.5rem;"></i>
                                </div>
                            @endif
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <i class="fas fa-trash fa-sm"></i>
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="text-danger mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ¿Estás seguro de eliminar este proveedor?
                    </h5>
                    
                    <div class="card border-danger mb-3">
                        <div class="card-body">
                            <h6 class="card-title text-dark mb-2">
                                <i class="fas fa-building me-1 text-warning"></i>
                                {{ $supplierToDelete->nombre }}
                            </h6>
                            
                            <div class="row text-center mb-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">NIT</small>
                                    <strong class="text-info">
                                        <i class="fas fa-id-card me-1"></i>
                                        {{ $supplierToDelete->nit }}
                                    </strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Email</small>
                                    <strong class="text-danger small">
                                        <i class="fas fa-envelope me-1"></i>
                                        {{ Str::limit($supplierToDelete->email, 20) }}
                                    </strong>
                                </div>
                            </div>
                            
                            @if($supplierToDelete->descripcion)
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-file-text me-1"></i>
                                    {{ Str::limit($supplierToDelete->descripcion, 80) }}
                                </p>
                            @endif
                            
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block">Móvil</small>
                                    <strong class="text-primary">
                                        <i class="fas fa-mobile-alt me-1"></i>
                                        {{ $supplierToDelete->movil }}
                                    </strong>
                                </div>
                                @if($supplierToDelete->fijo)
                                    <div class="col-6">
                                        <small class="text-muted d-block">Fijo</small>
                                        <strong class="text-secondary">
                                            <i class="fas fa-phone me-1"></i>
                                            {{ $supplierToDelete->fijo }}
                                        </strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Información:</strong> Esta acción cambiará el estado del proveedor a <strong>Inactivo</strong> 
                        y no se mostrará en la lista principal.
                    </div>
                    
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción afectará los registros relacionados con este proveedor
                    </div>
                @endif
            </div>
            
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary btn-lg me-2" wire:click="closeModals">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" 
                        class="btn btn-danger btn-lg" 
                        wire:click="confirmDelete"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="confirmDelete">
                        <i class="fas fa-trash me-2"></i>
                        Eliminar Proveedor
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
    
    .card-body {
        padding: 1rem;
    }
    
    .badge {
        font-size: 0.9em;
    }
    
    .border-danger {
        border-color: #dc3545 !important;
    }
</style>