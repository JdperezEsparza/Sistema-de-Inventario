{{-- resources/views/livewire/partials/salidas-delete-modal.blade.php --}}
@if($showDeleteModal)
<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5); z-index: 5000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center py-4">
                <div class="mb-4">
                    <div class="rounded-circle bg-red-light d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-trash-alt fa-2x text-red"></i>
                    </div>
                </div>
                <h5 class="mb-3 fw-bold">¿Estás seguro de que deseas eliminar esta salida?</h5>
                <p class="text-muted mb-0 px-3">
                    Esta acción cambiará el estado de la salida a <strong>inactivo</strong> y el stock del producto se ajustará automáticamente. 
                    Esta operación no se puede deshacer.
                </p>
            </div>

            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary px-4 me-2" wire:click="closeModals">
                    <i class="fas fa-times me-1"></i> Cancelar
                </button>
                <button type="button" class="btn btn-red px-4" wire:click="confirmDelete" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="confirmDelete">
                        <i class="fas fa-trash me-1"></i> Sí, Eliminar
                    </span>
                    <span wire:loading wire:target="confirmDelete">
                        <i class="fas fa-spinner fa-spin me-1"></i> Eliminando...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.modal.show {
    z-index: 5000 !important;
    display: block !important;
}

.bg-red {
    background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%) !important;
}

.btn-red {
    background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
    border-color: #dc3545;
    color: white;
}

.btn-red:hover {
    background: linear-gradient(135deg, #c82333 0%, #d62c1a 100%);
    border-color: #c82333;
    color: white;
}

.text-red {
    color: #dc3545 !important;
}

.bg-red-light {
    background-color: rgba(220, 53, 69, 0.1) !important;
}
</style>
@endif