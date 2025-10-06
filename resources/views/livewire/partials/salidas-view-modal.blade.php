{{-- resources/views/livewire/salidas/view.blade.php --}}
@if($showViewModal)
<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>
                    Detalles de la Salida #{{ $salidaId }}
                </h5>
                <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    {{-- Información del Cliente --}}
                    <div class="col-md-6">
                        <div class="card border-danger mb-3">
                            <div class="card-header text-white" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                                <h6 class="mb-0">
                                    <i class="fas fa-user me-1"></i> Información del Cliente
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($id_customers)
                                    @php
                                        $customer = $customers->find($id_customers);
                                    @endphp
                                    @if($customer)
                                        <p class="mb-1"><strong>Nombre:</strong> {{ $customer->firstname }} {{ $customer->lastname }}</p>
                                        <p class="mb-1"><strong>CC:</strong> {{ $customer->cc }}</p>
                                        <p class="mb-1"><strong>Email:</strong> {{ $customer->email ?? 'No disponible' }}</p>
                                        <p class="mb-0"><strong>Teléfono:</strong> {{ $customer->phone ?? 'No disponible' }}</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Información del Producto --}}
                    <div class="col-md-6">
                        <div class="card border-success mb-3">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-box me-1"></i> Información del Producto
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($id_productos)
                                    @php
                                        $producto = $productos->find($id_productos);
                                    @endphp
                                    @if($producto)
                                        <p class="mb-1"><strong>Nombre:</strong> {{ $producto->nombre }}</p>
                                        <p class="mb-1"><strong>Código:</strong> {{ $producto->codigo ?? 'No disponible' }}</p>
                                        <p class="mb-1"><strong>Stock Actual:</strong> 
                                            <span class="badge bg-info fs-6">{{ $producto->stock }}</span>
                                        </p>
                                        <p class="mb-0"><strong>Precio:</strong> ${{ number_format($producto->precio ?? 0, 2) }}</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detalles de la Salida --}}
                <div class="card border-warning mb-3">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-clipboard-list me-1"></i> Detalles de la Salida
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Cantidad:</strong> 
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-arrow-down me-1"></i>
                                        {{ number_format($cantidad) }}
                                    </span>
                                </p>
                                <p class="mb-2">
                                    <strong>ID de Salida:</strong> 
                                    <span class="badge bg-secondary fs-6">#{{ $salidaId }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Fecha de Creación:</strong> 
                                    <span class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        @if($salidaId)
                                            {{ \App\Models\Salida::find($salidaId)?->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                                        @endif
                                    </span>
                                </p>
                            </div>
                        </div>

                        {{-- Observación --}}
                        @if($observacion)
                            <div class="mt-3">
                                <strong>
                                    <i class="fas fa-sticky-note me-1 text-warning"></i>
                                    Observación:
                                </strong>
                                <div class="border rounded p-3 mt-2 bg-light">
                                    {{ $observacion }}
                                </div>
                            </div>
                        @else
                            <div class="mt-3">
                                <strong>
                                    <i class="fas fa-sticky-note me-1 text-warning"></i>
                                    Observación:
                                </strong>
                                <div class="text-muted fst-italic mt-1">Sin observaciones</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Archivo de Soporte --}}
                <div class="card border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-paperclip me-1"></i> Archivo de Soporte
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($soporte)
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-alt fa-2x text-info me-3"></i>
                                    <div>
                                        <strong class="d-block">{{ basename($soporte) }}</strong>
                                        <small class="text-muted">Archivo adjunto</small>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ Storage::url($soporte) }}" 
                                       target="_blank" 
                                       class="btn btn-info btn-sm me-2">
                                        <i class="fas fa-external-link-alt me-1"></i> Abrir
                                    </a>
                                    <a href="{{ Storage::url($soporte) }}" 
                                       download 
                                       class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-download me-1"></i> Descargar
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-file-excel fa-3x text-muted mb-2"></i>
                                <p class="text-muted mb-0">No hay archivo de soporte adjunto</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" wire:click="closeModals">
                    <i class="fas fa-times me-1"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .modal.show {
        display: block !important;
    }
    
    .badge {
        font-size: 0.9em;
    }
    
    .card-body p {
        line-height: 1.5;
    }
</style>
@endif