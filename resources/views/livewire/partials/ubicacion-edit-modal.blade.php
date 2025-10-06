{{-- resources/views/livewire/partials/ubicacion-edit-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Editar Ubicación
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <form wire:submit.prevent="update">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            {{-- Icono decorativo --}}
                            <div class="text-center mb-4">
                                <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                </div>
                            </div>

                            {{-- Nombre --}}
                            <div class="mb-3">
                                <label for="edit_nombre" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                    Nombre de la Ubicación <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="edit_nombre"
                                       class="form-control form-control-lg @error('nombre') is-invalid @enderror" 
                                       wire:model="nombre"
                                       placeholder="Ej: Almacén Principal, Estante A1, Bodega Norte...">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Descripción --}}
                            <div class="mb-3">
                                <label for="edit_descripcion" class="form-label">
                                    <i class="fas fa-align-left me-1 text-secondary"></i>
                                    Descripción
                                </label>
                                <textarea id="edit_descripcion"
                                          class="form-control @error('descripcion') is-invalid @enderror" 
                                          wire:model="descripcion"
                                          rows="4"
                                          placeholder="Describe la ubicación: características, capacidad, tipo de productos que alberga, etc. (opcional)"></textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Información adicional que ayude a identificar y usar esta ubicación
                                </div>
                            </div>

                            {{-- Información de productos --}}
                            @if($ubicacionId)
                                @php
                                    $ubicacion = \App\Models\Ubicacion::with('activeProducts')->find($ubicacionId);
                                    $productCount = $ubicacion ? $ubicacion->active_products_count : 0;
                                @endphp
                                
                                @if($productCount > 0)
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-boxes me-2"></i>
                                        <strong>Productos en esta ubicación:</strong> Esta ubicación actualmente tiene 
                                        <span class="badge bg-primary">{{ $productCount }}</span>
                                        {{ $productCount == 1 ? 'producto asignado' : 'productos asignados' }}.
                                    </div>
                                @else
                                    <div class="alert alert-secondary mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Esta ubicación no tiene productos asignados actualmente.
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="btn btn-info"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">
                            <i class="fas fa-save me-2"></i>
                            Actualizar Ubicación
                        </span>
                        <span wire:loading wire:target="update">
                            <i class="fas fa-spinner fa-spin me-2"></i>
                            Actualizando...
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
    
    .form-control:focus {
        border-color: #17a2b8;
        box-shadow: 0 0 0 0.25rem rgba(23, 162, 184, 0.25);
    }
</style>