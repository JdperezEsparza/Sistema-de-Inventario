{{-- resources/views/livewire/partials/product-edit-modal.blade.php - ACTUALIZADO CON UBICACIONES --}}

<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>
                    Editar Producto
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals"></button>
            </div>
            
            <form wire:submit.prevent="update">
                <div class="modal-body">
                    <div class="row">
                        {{-- Columna izquierda --}}
                        <div class="col-md-6">
                            {{-- Nombre --}}
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    <i class="fas fa-tag me-1 text-success"></i>
                                    Nombre del Producto <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="nombre"
                                       class="form-control @error('nombre') is-invalid @enderror" 
                                       wire:model="nombre"
                                       placeholder="Ingresa el nombre del producto">
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Descripción --}}
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">
                                    <i class="fas fa-align-left me-1 text-info"></i>
                                    Descripción
                                </label>
                                <textarea id="descripcion"
                                          class="form-control @error('descripcion') is-invalid @enderror" 
                                          wire:model="descripcion"
                                          rows="4"
                                          placeholder="Describe el producto (opcional)"></textarea>
                                @error('descripcion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Precio y Stock --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="precio" class="form-label">
                                            <i class="fas fa-dollar-sign me-1 text-success"></i>
                                            Precio
                                        </label>
                                        <input type="number" 
                                               id="precio"
                                               class="form-control @error('precio') is-invalid @enderror" 
                                               wire:model="precio"
                                               step="0.01"
                                               min="0"
                                               placeholder="0.00">
                                        @error('precio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">
                                            <i class="fas fa-warehouse me-1 text-warning"></i>
                                            Stock
                                        </label>
                                        <input type="number" 
                                               id="stock"
                                               class="form-control @error('stock') is-invalid @enderror" 
                                               wire:model="stock"
                                               min="0"
                                               placeholder="0">
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- NUEVA: Ubicación --}}
                            <div class="mb-3">
                                <label for="selectedUbicacion" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                    Ubicación
                                </label>
                                @if($ubicaciones->count() > 0)
                                    <select id="selectedUbicacion"
                                            class="form-select @error('selectedUbicacion') is-invalid @enderror" 
                                            wire:model="selectedUbicacion">
                                        <option value="">Seleccionar ubicación (opcional)</option>
                                        @foreach($ubicaciones as $ubicacion)
                                            <option value="{{ $ubicacion->id }}">
                                                {{ $ubicacion->nombre }}
                                                @if($ubicacion->descripcion)
                                                    - {{ Str::limit($ubicacion->descripcion, 30) }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('selectedUbicacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    
                                    {{-- Mostrar ubicación seleccionada --}}
                                    @if($selectedUbicacion)
                                        @php
                                            $ubicacionSeleccionada = $ubicaciones->find($selectedUbicacion);
                                        @endphp
                                        @if($ubicacionSeleccionada)
                                            <div class="mt-2">
                                                <small class="text-muted">Ubicación seleccionada:</small>
                                                <div class="mt-1">
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-map-marker-alt me-1"></i>
                                                        {{ $ubicacionSeleccionada->nombre }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Sin ubicación asignada
                                            </small>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No hay ubicaciones disponibles. 
                                        <a href="#" class="alert-link">Crea una ubicación primero</a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Columna derecha --}}
                        <div class="col-md-6">
                            {{-- Imagen --}}
                            <div class="mb-3">
                                <label for="imagenTemporal" class="form-label">
                                    <i class="fas fa-image me-1 text-primary"></i>
                                    Imagen del Producto
                                </label>
                                <input type="file" 
                                       id="imagenTemporal"
                                       class="form-control @error('imagenTemporal') is-invalid @enderror" 
                                       wire:model="imagenTemporal"
                                       accept="image/*">
                                @error('imagenTemporal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                {{-- Imagen actual o nueva vista previa --}}
                                <div class="mt-2 text-center">
                                    @if ($imagenTemporal)
                                        <img src="{{ $imagenTemporal->temporaryUrl() }}" 
                                             class="img-thumbnail border border-warning" 
                                             style="max-width: 150px; max-height: 150px; object-fit: cover;"
                                             alt="Nueva imagen">
                                        <p class="text-muted small mt-1">Nueva imagen</p>
                                    @elseif($imagen)
                                        @php
                                            $product = \App\Models\Product::find($productId);
                                            $imageUrl = $product ? $product->imagen_url : 'https://via.placeholder.com/150x150.png?text=Sin+Imagen';
                                        @endphp
                                        <img src="{{ $imageUrl }}" 
                                             class="img-thumbnail border border-secondary" 
                                             style="max-width: 150px; max-height: 150px; object-fit: cover;"
                                             alt="Imagen actual"
                                             onerror="this.src='https://via.placeholder.com/150x150.png?text=Sin+Imagen'">
                                        <p class="text-muted small mt-1">Imagen actual</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Categorías --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-tags me-1 text-warning"></i>
                                    Categorías
                                </label>
                                @if($categories->count() > 0)
                                    <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                                        @foreach($categories as $category)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       value="{{ $category->id }}" 
                                                       id="edit_category_{{ $category->id }}"
                                                       wire:model="selectedCategories">
                                                <label class="form-check-label" for="edit_category_{{ $category->id }}">
                                                    <span class="fw-medium">{{ $category->nombre }}</span>
                                                    @if($category->descripcion)
                                                        <small class="text-muted d-block">{{ Str::limit($category->descripcion, 40) }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    {{-- Mostrar categorías seleccionadas --}}
                                    @if(count($selectedCategories) > 0)
                                        <div class="mt-2">
                                            <small class="text-muted">Categorías seleccionadas:</small>
                                            <div class="mt-1">
                                                @foreach($categories->whereIn('id', $selectedCategories) as $category)
                                                    <span class="badge bg-warning text-dark me-1 mb-1">
                                                        {{ $category->nombre }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Sin categorías asignadas
                                            </small>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No hay categorías disponibles.
                                    </div>
                                @endif
                                @error('selectedCategories')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">
                        <i class="fas fa-times me-2"></i>
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="btn btn-success"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">
                            <i class="fas fa-save me-2"></i>
                            Actualizar Producto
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
    
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
    
    .badge {
        font-size: 0.8em;
    }
</style>