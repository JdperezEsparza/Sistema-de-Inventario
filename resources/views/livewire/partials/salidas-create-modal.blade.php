{{-- resources/views/livewire/partials/salidas-create-modal.blade.php --}}

@if($showCreateModal)
<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5); z-index: 10050;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            {{-- Header --}}
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>
                    Nueva Salida
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            {{-- Formulario --}}
            <form wire:submit.prevent="store">
                <div class="modal-body">
                    <div class="row">
                        {{-- Cliente --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user me-1 text-danger"></i>
                                    <strong>Cliente *</strong>
                                </label>
                                <select wire:model="id_customers" 
                                        class="form-select @error('id_customers') is-invalid @enderror">
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->firstname }} {{ $customer->lastname }}</option>
                                    @endforeach
                                </select>
                                @error('id_customers') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Producto --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-box me-1 text-success"></i>
                                    <strong>Producto *</strong>
                                </label>
                                <select wire:model="id_productos" 
                                        class="form-select @error('id_productos') is-invalid @enderror">
                                    <option value="">Seleccione un producto</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}">{{ $producto->nombre }} (Stock: {{ $producto->stock }})</option>
                                    @endforeach
                                </select>
                                @error('id_productos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Cantidad --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-sort-numeric-down me-1 text-primary"></i>
                                    <strong>Cantidad *</strong>
                                </label>
                                <input type="number" 
                                       wire:model="cantidad" 
                                       class="form-control @error('cantidad') is-invalid @enderror" 
                                       min="1"
                                       placeholder="Ingrese la cantidad">
                                @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Soporte --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-file me-1 text-info"></i>
                                    Soporte (Opcional)
                                </label>
                                <input type="file" 
                                       wire:model="soporteTemporal" 
                                       class="form-control @error('soporteTemporal') is-invalid @enderror"
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    PDF, imágenes o documentos Word. Máximo 5MB
                                </div>
                                @error('soporteTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                
                                {{-- Loading para archivo --}}
                                <div wire:loading wire:target="soporteTemporal" class="text-danger mt-2">
                                    <i class="fas fa-spinner fa-spin me-1"></i> Cargando archivo...
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Observación --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-sticky-note me-1 text-warning"></i>
                            Observación
                        </label>
                        <textarea wire:model="observacion" 
                                  class="form-control @error('observacion') is-invalid @enderror" 
                                  rows="3" 
                                  maxlength="1000"
                                  placeholder="Agregue cualquier observación relevante..."></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Máximo 1000 caracteres
                        </div>
                        @error('observacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Advertencia:</strong> La salida se registrará y reducirá automáticamente el stock del producto.
                    </div>
                </div>
                
                {{-- Footer --}}
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-1"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="store">
                            <i class="fas fa-save me-1"></i>
                            Guardar Salida
                        </span>
                        <span wire:loading wire:target="store">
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
        z-index: 10050 !important;
    }
    
    .badge {
        font-size: 0.9em;
    }
    
    .form-text {
        font-size: 0.875em;
    }
    
    /* Asegurar que los mensajes flash estén por encima */
    .alert:not(.modal .alert) {
        z-index: 99999 !important;
        position: relative !important;
    }
</style>
@endif