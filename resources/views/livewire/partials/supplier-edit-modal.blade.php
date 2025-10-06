{{-- resources/views/livewire/partials/supplier-edit-modal.blade.php --}}

<div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header text-dark bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Editar Proveedor
                </h5>
                <button type="button" class="btn-close" wire:click="closeModals"></button>
            </div>
            
            <form wire:submit.prevent="update">
                <div class="modal-body">
                    <div class="row">
                        {{-- Nombre --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-building me-1 text-warning"></i>
                                    <strong>Nombre *</strong>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nombre') is-invalid @enderror" 
                                       wire:model="nombre"
                                       placeholder="Ingresa el nombre del proveedor">
                                @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- NIT --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-id-card me-1 text-info"></i>
                                    <strong>NIT *</strong>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nit') is-invalid @enderror" 
                                       wire:model="nit"
                                       placeholder="Número de identificación tributaria">
                                @error('nit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Móvil --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-mobile-alt me-1 text-primary"></i>
                                    <strong>Móvil *</strong>
                                </label>
                                <input type="text" 
                                       class="form-control @error('movil') is-invalid @enderror" 
                                       wire:model="movil"
                                       placeholder="Número de celular">
                                @error('movil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Fijo --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-phone me-1 text-secondary"></i>
                                    Teléfono fijo (Opcional)
                                </label>
                                <input type="text" 
                                       class="form-control @error('fijo') is-invalid @enderror" 
                                       wire:model="fijo"
                                       placeholder="Número fijo (opcional)">
                                @error('fijo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope me-1 text-danger"></i>
                            <strong>Email *</strong>
                        </label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               wire:model="email"
                               placeholder="Correo electrónico de contacto">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Dirección --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-map-marker-alt me-1 text-warning"></i>
                            <strong>Dirección *</strong>
                        </label>
                        <input type="text" 
                               class="form-control @error('direccion') is-invalid @enderror" 
                               wire:model="direccion"
                               placeholder="Dirección completa del proveedor">
                        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    {{-- Cambiar Imagen --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-image me-1 text-info"></i>
                            Cambiar Imagen (Opcional)
                        </label>
                        <input type="file" 
                               class="form-control @error('imagenTemporal') is-invalid @enderror" 
                               wire:model="imagenTemporal"
                               accept="image/*">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Dejar vacío para mantener la imagen actual. Formatos: JPG, PNG, GIF. Tamaño máximo: 2MB
                        </div>
                        @error('imagenTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        
                        {{-- Loading para imagen --}}
                        <div wire:loading wire:target="imagenTemporal" class="text-warning mt-2">
                            <i class="fas fa-spinner fa-spin me-1"></i> Cargando imagen...
                        </div>
                    </div>
                    
                    {{-- Descripción --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-file-text me-1 text-secondary"></i>
                            Descripción (Opcional)
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  wire:model="descripcion"
                                  rows="4" 
                                  placeholder="Describe los productos o servicios que ofrece este proveedor..."
                                  maxlength="500"></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Máximo 500 caracteres
                        </div>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Vista previa de imagen --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-eye me-1 text-info"></i>
                            Vista Previa de Imagen
                        </label>
                        <div class="card border-info">
                            <div class="card-body text-center py-3">
                                @if($imagenTemporal)
                                    <div>
                                        <img src="{{ $imagenTemporal->temporaryUrl() }}" 
                                             class="img-thumbnail border border-warning" 
                                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                        <p class="text-warning mt-2 mb-0">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Nueva imagen seleccionada
                                        </p>
                                    </div>
                                @elseif($imagen)
                                    <div>
                                        <img src="{{ Storage::url($imagen) }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                        <p class="text-muted mt-2 mb-0">
                                            <i class="fas fa-image me-1"></i>
                                            Imagen actual
                                        </p>
                                    </div>
                                @else
                                    <div class="text-muted">
                                        <i class="fas fa-building fa-3x mb-2 opacity-50"></i>
                                        <p class="mb-0">Sin imagen</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Nota:</strong> Los cambios se aplicarán inmediatamente al guardar.
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-1"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning text-dark" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">
                            <i class="fas fa-save me-1"></i>
                            Actualizar Proveedor
                        </span>
                        <span wire:loading wire:target="update">
                            <i class="fas fa-spinner fa-spin me-1"></i>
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
    
    .form-text {
        font-size: 0.875em;
    }
    
    .img-thumbnail {
        transition: transform 0.2s ease;
    }
    
    .img-thumbnail:hover {
        transform: scale(1.05);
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
</style>