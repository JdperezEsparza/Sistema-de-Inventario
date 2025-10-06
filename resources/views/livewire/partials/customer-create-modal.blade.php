{{-- resources/views/livewire/partials/customer-create-modal.blade.php --}}

<div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-xl">
        <div class="modal-content shadow">
            {{-- Header mejorado --}}
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>
                    Nuevo Cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <form wire:submit.prevent="store">
                <div class="modal-body">
                    {{-- Información Personal --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-user me-2 text-primary"></i>
                                Información Personal
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Nombre --}}
                                <div class="col-md-6 mb-3">
                                    <label for="firstname" class="form-label">
                                        <i class="fas fa-user text-primary me-1"></i>
                                        Nombre <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('firstname') is-invalid @enderror" 
                                           id="firstname" 
                                           wire:model="firstname"
                                           placeholder="Ingresa el nombre">
                                    @error('firstname')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                {{-- Apellido --}}
                                <div class="col-md-6 mb-3">
                                    <label for="lastname" class="form-label">
                                        <i class="fas fa-user text-primary me-1"></i>
                                        Apellido <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('lastname') is-invalid @enderror" 
                                           id="lastname" 
                                           wire:model="lastname"
                                           placeholder="Ingresa el apellido">
                                    @error('lastname')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                {{-- CC --}}
                                <div class="col-md-6 mb-3">
                                    <label for="cc" class="form-label">
                                        <i class="fas fa-id-card text-primary me-1"></i>
                                        Cédula <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('cc') is-invalid @enderror" 
                                           id="cc" 
                                           wire:model="cc"
                                           placeholder="Número de documento">
                                    @error('cc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope text-danger me-1"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" 
                                           class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                           id="email" 
                                           wire:model="email"
                                           placeholder="correo@ejemplo.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Información de Contacto --}}
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-phone me-2 text-success"></i>
                                Información de Contacto
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Móvil --}}
                                <div class="col-md-6 mb-3">
                                    <label for="movil" class="form-label">
                                        <i class="fas fa-mobile-alt text-success me-1"></i>
                                        Móvil <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" 
                                           class="form-control form-control-lg @error('movil') is-invalid @enderror" 
                                           id="movil" 
                                           wire:model="movil"
                                           placeholder="Número de celular">
                                    @error('movil')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                {{-- Fijo --}}
                                <div class="col-md-6 mb-3">
                                    <label for="fijo" class="form-label">
                                        <i class="fas fa-phone text-secondary me-1"></i>
                                        Teléfono Fijo
                                        <small class="text-muted">(opcional)</small>
                                    </label>
                                    <input type="tel" 
                                           class="form-control form-control-lg @error('fijo') is-invalid @enderror" 
                                           id="fijo" 
                                           wire:model="fijo"
                                           placeholder="Número fijo">
                                    @error('fijo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Dirección --}}
                            <div class="mb-0">
                                <label for="direccion" class="form-label">
                                    <i class="fas fa-map-marker-alt text-warning me-1"></i>
                                    Dirección <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('direccion') is-invalid @enderror" 
                                       id="direccion" 
                                       wire:model="direccion"
                                       placeholder="Dirección completa del cliente">
                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Información Adicional --}}
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-info-circle me-2 text-info"></i>
                                Información Adicional
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                {{-- Imagen --}}
                                <div class="col-md-6 mb-3">
                                    <label for="imagenTemporal" class="form-label">
                                        <i class="fas fa-image text-info me-1"></i>
                                        Foto del Cliente
                                    </label>
                                    <input type="file" 
                                           class="form-control @error('imagenTemporal') is-invalid @enderror" 
                                           id="imagenTemporal" 
                                           accept="image/*"
                                           wire:model="imagenTemporal">
                                    @error('imagenTemporal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Formatos permitidos: JPG, PNG, GIF (máx. 2MB)
                                    </div>
                                </div>

                                {{-- Preview de imagen --}}
                                @if($imagenTemporal)
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Vista Previa:</label>
                                        <div class="text-center">
                                            <div class="position-relative d-inline-block">
                                                <img src="{{ $imagenTemporal->temporaryUrl() }}" 
                                                     class="rounded-circle border shadow"
                                                     width="120" height="120"
                                                     style="object-fit: cover;">
                                                <div class="position-absolute top-0 start-100 translate-middle">
                                                    <span class="badge bg-success rounded-pill">
                                                        <i class="fas fa-check"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Notas --}}
                            <div class="mb-0">
                                <label for="notas" class="form-label">
                                    <i class="fas fa-sticky-note text-info me-1"></i>
                                    Notas y Observaciones
                                </label>
                                <textarea class="form-control @error('notas') is-invalid @enderror" 
                                          id="notas" 
                                          rows="4" 
                                          wire:model="notas"
                                          placeholder="Información adicional sobre el cliente (preferencias, observaciones especiales, etc.)"></textarea>
                                @error('notas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    Esta información aparecerá en la lista de clientes
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer mejorado --}}
                <div class="modal-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="text-muted">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Los campos con <span class="text-danger">*</span> son obligatorios
                            </small>
                        </div>
                        <div>
                            <button type="button" class="btn btn-secondary me-2" wire:click="closeModals">
                                <i class="fas fa-times me-1"></i>
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>
                                Guardar Cliente
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>