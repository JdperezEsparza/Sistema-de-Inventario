{{-- resources/views/livewire/partials/salidas-edit-modal.blade.php --}}
@if($showEditModal)
<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5); z-index: 5000;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Editar Salida #{{ $salidaId }}
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
            </div>
            
            <form wire:submit.prevent="update">
                <div class="modal-body">
                    <div class="row">
                        {{-- Cliente --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-user me-1 text-red"></i>
                                    <strong>Cliente *</strong>
                                </label>
                                <select class="form-select @error('id_customers') is-invalid @enderror" 
                                        wire:model="id_customers">
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->firstname }} {{ $customer->lastname }} - CC: {{ $customer->cc }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_customers')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Producto --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-box me-1 text-success"></i>
                                    <strong>Producto *</strong>
                                </label>
                                <select class="form-select @error('id_productos') is-invalid @enderror" 
                                        wire:model="id_productos">
                                    <option value="">Seleccione un producto</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}">
                                            {{ $producto->nombre }} (Stock: {{ $producto->stock }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_productos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Cantidad --}}
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-sort-numeric-down me-1 text-primary"></i>
                                    <strong>Cantidad *</strong>
                                </label>
                                <input type="number" 
                                       class="form-control @error('cantidad') is-invalid @enderror" 
                                       wire:model="cantidad" 
                                       placeholder="Ingrese la cantidad"
                                       min="1">
                                @error('cantidad')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Observación --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-sticky-note me-1 text-warning"></i>
                            Observación
                        </label>
                        <textarea class="form-control @error('observacion') is-invalid @enderror" 
                                  wire:model="observacion" 
                                  rows="3" 
                                  placeholder="Agregue cualquier observación relevante..."
                                  maxlength="1000"></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Máximo 1000 caracteres
                        </div>
                        @error('observacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Archivo de Soporte Actual --}}
                    @if($soporte)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-file me-1 text-info"></i>
                                Archivo Actual
                            </label>
                            <div class="card border-info">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-alt fa-2x text-info me-3"></i>
                                            <div>
                                                <strong class="d-block">{{ basename($soporte) }}</strong>
                                                <small class="text-muted">Archivo actual</small>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="{{ Storage::url($soporte) }}" 
                                               target="_blank" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-external-link-alt me-1"></i> Ver
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Nuevo Archivo de Soporte --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-paperclip me-1 text-info"></i>
                            {{ $soporte ? 'Cambiar Archivo de Soporte' : 'Archivo de Soporte' }} (Opcional)
                        </label>
                        <input type="file" 
                               class="form-control @error('soporteTemporal') is-invalid @enderror" 
                               wire:model="soporteTemporal" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            PDF, imágenes o documentos Word. Máximo 5MB
                            @if($soporte) 
                                <br><strong class="text-warning">Nota:</strong> Si selecciona un nuevo archivo, reemplazará el actual.
                            @endif
                        </div>
                        @error('soporteTemporal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        {{-- Loading para archivo --}}
                        <div wire:loading wire:target="soporteTemporal" class="text-warning mt-2">
                            <i class="fas fa-spinner fa-spin me-1"></i> Cargando archivo...
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Advertencia:</strong> Los cambios en la cantidad afectarán automáticamente el stock del producto.
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-red" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">
                            <i class="fas fa-save me-1"></i> Actualizar Salida
                        </span>
                        <span wire:loading wire:target="update">
                            <i class="fas fa-spinner fa-spin me-1"></i> Actualizando...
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
        z-index: 5000 !important;
    }
    
    .badge {
        font-size: 0.9em;
    }
    
    .form-text {
        font-size: 0.875em;
    }
    
    .card-body {
        background-color: #f8f9fa;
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
</style>
@endif