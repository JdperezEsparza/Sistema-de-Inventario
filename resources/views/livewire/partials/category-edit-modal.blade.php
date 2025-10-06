{{-- resources/views/livewire/partials/category-edit-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white bg-primary">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Editar Categoría
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <form wire:submit.prevent="update">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-tag me-1 text-primary"></i>
                                    <strong>Nombre de la Categoría *</strong>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('nombre') is-invalid @enderror" 
                                       wire:model="nombre"
                                       placeholder="Ej. Electrónicos, Ropa, Hogar, etc.">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-align-left me-1 text-primary"></i>
                                    Descripción (Opcional)
                                </label>
                                <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                          rows="4" 
                                          wire:model="descripcion"
                                          placeholder="Agregue una descripción para esta categoría..."
                                          maxlength="1000"></textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Máximo 1000 caracteres
                                </div>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Vista previa --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-eye me-1 text-info"></i>
                            Vista Previa de la Categoría
                        </label>
                        <div class="card border-primary">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-tag fa-lg"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h6 class="mb-1 text-primary">
                                            {{ $nombre ?: 'Nombre de la categoría' }}
                                        </h6>
                                        <p class="text-muted mb-0 small">
                                            {{ $descripcion ?: 'Descripción de la categoría' }}
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-boxes me-1"></i>
                                            productos existentes
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Nota:</strong> Los cambios se aplicarán inmediatamente. Los productos ya asociados a esta categoría mantendrán su relación.
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-1"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">
                            <i class="fas fa-save me-1"></i>
                            Guardar Cambios
                        </span>
                        <span wire:loading wire:target="update">
                            <i class="fas fa-spinner fa-spin me-1"></i>
                            Guardando...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .modal.show {
        display: block !important;
    }
    
    .form-text {
        font-size: 0.875em;
    }
    
    .card-body {
        padding: 1.25rem;
    }
</style>