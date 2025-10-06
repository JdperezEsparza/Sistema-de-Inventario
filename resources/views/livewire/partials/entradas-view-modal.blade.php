<!-- resources/views/livewire/partials/entradas-view-modal.blade.php -->

<div class="modal-header">
    <h5 class="modal-title">
        <i class="fas fa-eye mr-2"></i>
        Detalles de la Entrada #{{ $entrada->id }}
    </h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">
    <div class="row">
        <!-- Información básica -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i>
                        Información General
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="font-weight-bold">ID de Entrada:</label>
                                <p class="mb-2">#{{ $entrada->id }}</p>
                            </div>
                            
                            <div class="info-item">
                                <label class="font-weight-bold">Proveedor:</label>
                                <p class="mb-2">
                                    <i class="fas fa-building mr-1"></i>
                                    {{ $entrada->proveedor->nombre ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="info-item">
                                <label class="font-weight-bold">Producto:</label>
                                <p class="mb-2">
                                    <i class="fas fa-box mr-1"></i>
                                    {{ $entrada->producto->nombre ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="info-item">
                                <label class="font-weight-bold">Cantidad:</label>
                                <p class="mb-2">
                                    <span class="badge badge-info badge-lg">
                                        {{ number_format($entrada->cantidad) }} unidades
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="font-weight-bold">Estado:</label>
                                <p class="mb-2">
                                    <span class="badge {{ $entrada->estado ? 'badge-success' : 'badge-secondary' }} badge-lg">
                                        <i class="fas {{ $entrada->estado ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                                        {{ $entrada->estado ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </p>
                            </div>

                            <div class="info-item">
                                <label class="font-weight-bold">Fecha de Creación:</label>
                                <p class="mb-2">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $entrada->created_at->format('d/m/Y H:i:s') }}
                                </p>
                            </div>

                            <div class="info-item">
                                <label class="font-weight-bold">Última Actualización:</label>
                                <p class="mb-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $entrada->updated_at->format('d/m/Y H:i:s') }}
                                </p>
                            </div>

                            @if($entrada->soporte)
                            <div class="info-item">
                                <label class="font-weight-bold">Archivo de Soporte:</label>
                                <p class="mb-2">
                                    <a href="{{ Storage::url($entrada->soporte) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file mr-1"></i>
                                        Ver Archivo
                                    </a>
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Observación -->
    @if($entrada->observacion)
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-comment mr-2"></i>
                        Observación
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $entrada->observacion }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Información del proveedor y producto -->
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-building mr-2"></i>
                        Datos del Proveedor
                    </h6>
                </div>
                <div class="card-body">
                    @if($entrada->proveedor)
                    <div class="info-item">
                        <label class="font-weight-bold">Nombre:</label>
                        <p class="mb-2">{{ $entrada->proveedor->nombre }}</p>
                    </div>
                    <div class="info-item">
                        <label class="font-weight-bold">NIT:</label>
                        <p class="mb-2">{{ $entrada->proveedor->nit }}</p>
                    </div>
                    <div class="info-item">
                        <label class="font-weight-bold">Email:</label>
                        <p class="mb-2">
                            <a href="mailto:{{ $entrada->proveedor->email }}">
                                {{ $entrada->proveedor->email }}
                            </a>
                        </p>
                    </div>
                    <div class="info-item">
                        <label class="font-weight-bold">Teléfono:</label>
                        <p class="mb-0">{{ $entrada->proveedor->movil }}</p>
                    </div>
                    @else
                    <p class="text-muted">Información de proveedor no disponible</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-box mr-2"></i>
                        Datos del Producto
                    </h6>
                </div>
                <div class="card-body">
                    @if($entrada->producto)
                    <div class="info-item">
                        <label class="font-weight-bold">Nombre:</label>
                        <p class="mb-2">{{ $entrada->producto->nombre }}</p>
                    </div>
                    @if($entrada->producto->descripcion)
                    <div class="info-item">
                        <label class="font-weight-bold">Descripción:</label>
                        <p class="mb-2">{{ $entrada->producto->descripcion }}</p>
                    </div>
                    @endif
                    <div class="info-item">
                        <label class="font-weight-bold">Precio:</label>
                        <p class="mb-2">
                            @if($entrada->producto->precio)
                                ${{ number_format($entrada->producto->precio, 2) }}
                            @else
                                <span class="text-muted">No definido</span>
                            @endif
                        </p>
                    </div>
                    <div class="info-item">
                        <label class="font-weight-bold">Stock Actual:</label>
                        <p class="mb-0">
                            <span class="badge badge-primary">
                                {{ number_format($entrada->producto->stock) }} unidades
                            </span>
                        </p>
                    </div>
                    @else
                    <p class="text-muted">Información de producto no disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Impacto en stock -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="alert {{ $entrada->estado ? 'alert-success' : 'alert-warning' }}">
                <h6>
                    <i class="fas fa-info-circle mr-2"></i>
                    Impacto en Stock
                </h6>
                @if($entrada->estado)
                    <p class="mb-0">
                        Esta entrada está <strong>ACTIVA</strong> y ha sumado 
                        <strong>{{ number_format($entrada->cantidad) }} unidades</strong> 
                        al stock del producto "{{ $entrada->producto->nombre ?? 'N/A' }}".
                    </p>
                @else
                    <p class="mb-0">
                        Esta entrada está <strong>INACTIVA</strong> y no afecta el stock del producto. 
                        Para que impacte el inventario, debe activarla.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        <i class="fas fa-times mr-1"></i>
        Cerrar
    </button>
    <button type="button" 
            class="btn btn-warning" 
            onclick="editarEntrada({{ $entrada->id }}); $('#viewEntradaModal').modal('hide');">
        <i class="fas fa-edit mr-1"></i>
        Editar
    </button>
    <button type="button" 
            class="btn {{ $entrada->estado ? 'btn-secondary' : 'btn-success' }}"
            onclick="toggleEstado({{ $entrada->id }}); $('#viewEntradaModal').modal('hide');">
        <i class="fas {{ $entrada->estado ? 'fa-pause' : 'fa-play' }} mr-1"></i>
        {{ $entrada->estado ? 'Desactivar' : 'Activar' }}
    </button>
</div>

<style>
.info-item {
    margin-bottom: 15px;
}

.info-item label {
    color: #495057;
    margin-bottom: 5px;
    display: block;
}

.info-item p {
    color: #6c757d;
    margin-bottom: 0;
}

.badge-lg {
    font-size: 0.9em;
    padding: 0.5em 0.75em;
}

.card-header h6 {
    color: #495057;
}
</style>