{{-- resources/views/livewire/informes-manager.blade.php --}}

<div>
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Informes y Estadísticas
                    </h4>
                    <p class="text-muted mb-0">
                        Análisis de entradas y salidas de inventario
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros de fecha --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="tipoFiltro" class="form-label">Período</label>
                    <select wire:model.live="tipoFiltro" id="tipoFiltro" class="form-select">
                        <option value="mes">Este mes</option>
                        <option value="año">Este año</option>
                        <option value="personalizado">Personalizado</option>
                    </select>
                </div>
                
                @if($tipoFiltro === 'personalizado')
                    <div class="col-md-3">
                        <label for="fechaInicio" class="form-label">Fecha inicio</label>
                        <input type="date" 
                               wire:model.live.debounce.500ms="fechaInicio" 
                               id="fechaInicio" 
                               class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="fechaFin" class="form-label">Fecha fin</label>
                        <input type="date" 
                               wire:model.live.debounce.500ms="fechaFin" 
                               id="fechaFin" 
                               class="form-control">
                    </div>
                @endif
                
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="button" class="btn btn-outline-primary" wire:click="cargarDatos">
                            <i class="fas fa-sync-alt"></i> Actualizar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Indicador de carga --}}
    <div wire:loading.delay class="text-center py-4 mb-4">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando datos...</span>
        </div>
        <p class="mt-2 text-muted">Generando informes...</p>
    </div>

    {{-- Tarjetas de estadísticas generales --}}
    <div class="row mb-4" wire:loading.remove>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-arrow-down fa-2x opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Total Entradas</h6>
                            <h3 class="mb-0">{{ number_format($totalEntradas) }}</h3>
                            <small class="opacity-75">{{ number_format($cantidadTotalEntradas) }} unidades</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-arrow-up fa-2x opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Total Salidas</h6>
                            <h3 class="mb-0">{{ number_format($totalSalidas) }}</h3>
                            <small class="opacity-75">{{ number_format($cantidadTotalSalidas) }} unidades</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Valor Entradas</h6>
                            <h3 class="mb-0">${{ number_format($valorTotalEntradas, 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-chart-line fa-2x opacity-75"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Valor Salidas</h6>
                            <h3 class="mb-0">${{ number_format($valorTotalSalidas, 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Gráficos principales --}}
    <div class="row mb-4" wire:loading.remove>
        {{-- Gráfico de pastel - Entradas por Producto --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2 text-primary"></i>
                        Entradas por Producto
                    </h5>
                    <small class="text-muted">Distribución de cantidades de entrada por producto</small>
                </div>
                <div class="card-body">
                    @if(count($entradasPorProducto) > 0)
                        <div class="position-relative">
                            <canvas id="chartEntradasProducto" width="300" height="300"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-chart-pie fa-3x mb-3 opacity-50"></i>
                            <p>No hay datos de entradas para mostrar</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Gráfico de barras - Salidas por Producto --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2 text-success"></i>
                        Top Salidas por Producto
                    </h5>
                    <small class="text-muted">Productos con más salidas en el período</small>
                </div>
                <div class="card-body">
                    @if(count($salidasPorProducto) > 0)
                        <div class="position-relative">
                            <canvas id="chartSalidasProducto" width="300" height="300"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-chart-bar fa-3x mb-3 opacity-50"></i>
                            <p>No hay datos de salidas para mostrar</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Top productos --}}
    <div class="row" wire:loading.remove>
        {{-- Top productos - Entradas --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2 text-warning"></i>
                        Top Productos - Entradas
                    </h5>
                    <small class="text-muted">Productos con mayor ingreso</small>
                </div>
                <div class="card-body">
                    @if(count($topProductosEntradas) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topProductosEntradas as $index => $producto)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary rounded-pill me-3">{{ $index + 1 }}</span>
                                        <span>{{ $producto['producto'] }}</span>
                                    </div>
                                    <span class="badge bg-success">{{ number_format($producto['total_cantidad']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-box-open fa-2x mb-2"></i>
                            <p class="mb-0">No hay datos disponibles</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Top productos - Salidas --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2 text-danger"></i>
                        Top Productos - Salidas
                    </h5>
                    <small class="text-muted">Productos con mayor salida</small>
                </div>
                <div class="card-body">
                    @if(count($topProductosSalidas) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topProductosSalidas as $index => $producto)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-danger rounded-pill me-3">{{ $index + 1 }}</span>
                                        <span>{{ $producto['producto'] }}</span>
                                    </div>
                                    <span class="badge bg-warning text-dark">{{ number_format($producto['total_cantidad']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-box-open fa-2x mb-2"></i>
                            <p class="mb-0">No hay datos disponibles</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts para los gráficos --}}
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
    let chartEntradas = null;
    let chartSalidas = null;

    function initCharts() {
        console.log('Inicializando gráficos...');
        
        // Destruir gráficos existentes
        if (chartEntradas) {
            chartEntradas.destroy();
            chartEntradas = null;
        }
        if (chartSalidas) {
            chartSalidas.destroy();
            chartSalidas = null;
        }
        
        // Datos para gráfico de pastel - Entradas por Producto
        const entradasData = @json($entradasPorProducto);
        console.log('Datos entradas:', entradasData);
        
        if (entradasData && entradasData.length > 0) {
            const ctxEntradas = document.getElementById('chartEntradasProducto');
            if (ctxEntradas) {
                chartEntradas = new Chart(ctxEntradas, {
                    type: 'pie',
                    data: {
                        labels: entradasData.map(item => item.label),
                        datasets: [{
                            data: entradasData.map(item => item.value),
                            backgroundColor: [
                                '#FF6384',
                                '#36A2EB', 
                                '#FFCE56',
                                '#4BC0C0',
                                '#9966FF',
                                '#FF9F40',
                                '#FF6384',
                                '#C9CBCF',
                                '#4BC0C0',
                                '#FF6384'
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                                        return context.label + ': ' + context.parsed.toLocaleString() + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
                console.log('Gráfico de entradas creado');
            } else {
                console.log('Canvas de entradas no encontrado');
            }
        } else {
            console.log('No hay datos de entradas para mostrar');
        }
        
        // Datos para gráfico de barras - Salidas por Producto
        const salidasData = @json($salidasPorProducto);
        console.log('Datos salidas por producto:', salidasData);
        
        if (salidasData && salidasData.length > 0) {
            const ctxSalidas = document.getElementById('chartSalidasProducto');
            if (ctxSalidas) {
                // Generar colores dinámicamente para cada producto
                const colores = [
                    'rgba(40, 167, 69, 0.8)',   // Verde
                    'rgba(220, 53, 69, 0.8)',   // Rojo
                    'rgba(255, 193, 7, 0.8)',   // Amarillo
                    'rgba(0, 123, 255, 0.8)',   // Azul
                    'rgba(108, 117, 125, 0.8)', // Gris
                    'rgba(253, 126, 20, 0.8)',  // Naranja
                    'rgba(111, 66, 193, 0.8)',  // Púrpura
                    'rgba(32, 201, 151, 0.8)',  // Teal
                    'rgba(255, 105, 180, 0.8)', // Rosa
                    'rgba(75, 192, 192, 0.8)'   // Cian
                ];
                
                const coloresBorde = [
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(0, 123, 255, 1)',
                    'rgba(108, 117, 125, 1)',
                    'rgba(253, 126, 20, 1)',
                    'rgba(111, 66, 193, 1)',
                    'rgba(32, 201, 151, 1)',
                    'rgba(255, 105, 180, 1)',
                    'rgba(75, 192, 192, 1)'
                ];
                
                chartSalidas = new Chart(ctxSalidas, {
                    type: 'bar',
                    data: {
                        labels: salidasData.map(item => {
                            // Truncar nombres largos para mejor visualización
                            return item.label.length > 15 ? 
                                   item.label.substring(0, 15) + '...' : 
                                   item.label;
                        }),
                        datasets: [{
                            label: 'Cantidad de Salidas',
                            data: salidasData.map(item => item.value),
                            backgroundColor: salidasData.map((item, index) => colores[index % colores.length]),
                            borderColor: salidasData.map((item, index) => coloresBorde[index % coloresBorde.length]),
                            borderWidth: 2,
                            borderRadius: 6,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    title: function(context) {
                                        // Mostrar el nombre completo en el tooltip
                                        return salidasData[context[0].dataIndex].label;
                                    },
                                    label: function(context) {
                                        return 'Cantidad: ' + context.parsed.y.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.1)'
                                },
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 0
                                }
                            }
                        }
                    }
                });
                console.log('Gráfico de salidas por producto creado');
            } else {
                console.log('Canvas de salidas no encontrado');
            }
        } else {
            console.log('No hay datos de salidas para mostrar');
        }
    }

    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function () {
        // Pequeño delay para asegurar que todo esté cargado
        setTimeout(() => {
            initCharts();
        }, 500);
    });

    // También inicializar después de actualizaciones de Livewire
    document.addEventListener('livewire:navigated', function() {
        setTimeout(() => {
            initCharts();
        }, 500);
    });
</script>
@endpush

{{-- Estilos adicionales --}}
@push('styles')
<style>
    .card {
        transition: transform 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .list-group-item {
        border: none;
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
    
    .badge {
        font-size: 0.75em;
    }
    
    canvas {
        max-height: 300px;
    }
    
    @media (max-width: 768px) {
        canvas {
            max-height: 250px;
        }
        
        .card-body {
            padding: 1rem 0.75rem;
        }
    }
</style>
@endpush