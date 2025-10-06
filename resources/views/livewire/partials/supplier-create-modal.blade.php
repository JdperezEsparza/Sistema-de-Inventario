<div class="modal fade show" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            
            {{-- Header --}}
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%);">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>
                    Crear Nuevo Proveedor
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            {{-- Formulario --}}
            <form wire:submit.prevent="store">
                <div class="modal-body">
                    <div class="row">
                        {{-- Nombre --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-tag me-1 text-success"></i>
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
                                    Teléfono fijo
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
                    
                    {{-- Imagen --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-image me-1 text-primary"></i>
                            Imagen
                        </label>
                        <input type="file" 
                               class="form-control @error('imagenTemporal') is-invalid @enderror" 
                               wire:model="imagenTemporal"
                               accept="image/*">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB
                        </div>
                        @error('imagenTemporal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    {{-- Descripción --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-file-text me-1 text-secondary"></i>
                            Descripción
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  wire:model="descripcion"
                                  rows="4" 
                                  placeholder="Describe los productos o servicios que ofrece este proveedor..."></textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Vista previa de imagen --}}
                    @if($imagenTemporal)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-eye me-1 text-success"></i>
                                Vista previa:
                            </label>
                            <div class="text-center">
                                <img src="{{ $imagenTemporal->temporaryUrl() }}" 
                                     class="img-thumbnail shadow"
                                     style="max-width: 200px; max-height: 200px; object-fit: cover;"
                                     alt="Vista previa">
                            </div>
                        </div>
                    @endif
                </div>
                
                {{-- Footer --}}
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-1"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i>
                        Guardar Proveedor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
