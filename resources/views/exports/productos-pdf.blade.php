<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        .header .subtitle {
            color: #666;
            margin: 5px 0;
            font-size: 14px;
        }

        .header .date {
            color: #888;
            font-size: 11px;
            font-style: italic;
        }

        .filters {
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .filters h3 {
            margin: 0 0 10px 0;
            color: #495057;
            font-size: 14px;
        }

        .filters p {
            margin: 5px 0;
            color: #6c757d;
        }

        .stats-container {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .stats-row {
            display: table-row;
        }

        .stat-card {
            display: table-cell;
            width: 33.33%;
            padding: 15px;
            margin: 0 5px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            text-align: center;
            border-radius: 5px;
        }

        .stat-card.first {
            background-color: #e3f2fd;
            border-color: #2196f3;
        }

        .stat-card.second {
            background-color: #e8f5e8;
            border-color: #4caf50;
        }

        .stat-card.third {
            background-color: #fff3e0;
            border-color: #ff9800;
        }

        .stat-card .label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }

        .stat-card .value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #495057;
            color: white;
            padding: 8px 5px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #333;
        }

        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            font-size: 9px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            display: inline-block;
            margin: 1px;
        }

        .badge-primary {
            background-color: #007bff;
            color: white;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #666;
            font-size: 10px;
        }

        .no-break {
            page-break-inside: avoid;
        }

        .page-break {
            page-break-before: always;
        }

        .precio {
            font-weight: bold;
            color: #28a745;
        }

        .valor-total {
            font-weight: bold;
            color: #007bff;
        }

        .sin-datos {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    {{-- Encabezado --}}
    <div class="header">
        <h1>REPORTE DE PRODUCTOS EN INVENTARIO</h1>
        <div class="subtitle">Sistema de Gestión de Inventario</div>
        <div class="date">Generado el: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    {{-- Filtros aplicados --}}
    @if($filtros['search'] || $filtros['categoryFilter'] || $filtros['ubicacionFilter'])
    <div class="filters">
        <h3>Filtros Aplicados:</h3>
        @if($filtros['search'])
            <p><strong>Búsqueda:</strong> "{{ $filtros['search'] }}"</p>
        @endif
        @if($filtros['categoryFilter'])
            <p><strong>Categoría:</strong> ID {{ $filtros['categoryFilter'] }}</p>
        @endif
        @if($filtros['ubicacionFilter'])
            <p><strong>Ubicación:</strong> 
                @if($filtros['ubicacionFilter'] === 'sin_ubicacion')
                    Sin ubicación
                @else
                    ID {{ $filtros['ubicacionFilter'] }}
                @endif
            </p>
        @endif
    </div>
    @endif

    {{-- Estadísticas resumen --}}
    <div class="stats-container">
        <div class="stats-row">
            <div class="stat-card first">
                <div class="label">Total Productos</div>
                <div class="value">{{ number_format($estadisticas['totalProductos']) }}</div>
            </div>
            <div class="stat-card second">
                <div class="label">Stock Total</div>
                <div class="value">{{ number_format($estadisticas['stockTotal']) }}</div>
            </div>
            <div class="stat-card third">
                <div class="label">Valor Inventario</div>
                <div class="value">${{ number_format($estadisticas['valorTotal'], 2) }}</div>
            </div>
        </div>
    </div>

    {{-- Tabla de productos --}}
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Nombre</th>
                    <th width="25%">Descripción</th>
                    <th width="10%">Precio</th>
                    <th width="8%">Stock</th>
                    <th width="15%">Categorías</th>
                    <th width="10%">Ubicación</th>
                    <th width="12%">Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr class="no-break">
                        <td class="text-center">
                            <span class="badge badge-primary">#{{ $producto->id }}</span>
                        </td>
                        <td>
                            <strong>{{ $producto->nombre }}</strong>
                        </td>
                        <td>
                            {{ Str::limit($producto->descripcion ?? 'Sin descripción', 80) }}
                        </td>
                        <td class="text-right">
                            @if($producto->precio)
                                <span class="precio">${{ number_format($producto->precio, 2) }}</span>
                            @else
                                <span class="sin-datos">Sin precio</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ number_format($producto->stock) }}</span>
                        </td>
                        <td>
                            @if($producto->activeCategories && $producto->activeCategories->count() > 0)
                                @foreach($producto->activeCategories->take(3) as $categoria)
                                    <span class="badge badge-secondary">{{ $categoria->nombre }}</span>
                                @endforeach
                                @if($producto->activeCategories->count() > 3)
                                    <span class="badge badge-secondary">+{{ $producto->activeCategories->count() - 3 }}</span>
                                @endif
                            @else
                                <span class="sin-datos">Sin categoría</span>
                            @endif
                        </td>
                        <td>
                            @if($producto->ubicacion)
                                <span class="badge badge-warning">{{ $producto->ubicacion->nombre }}</span>
                            @else
                                <span class="sin-datos">Sin ubicación</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($producto->precio)
                                <span class="valor-total">${{ number_format($producto->precio * $producto->stock, 2) }}</span>
                            @else
                                <span class="sin-datos">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center sin-datos">
                            No se encontraron productos para mostrar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pie de página --}}
    <div class="footer">
        <p>Este reporte contiene información confidencial del inventario.</p>
        <p>Documento generado automáticamente por el Sistema de Gestión de Inventario</p>
    </div>
</body>
</html>