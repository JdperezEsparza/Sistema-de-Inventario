{{-- resources/views/exports/productos-report.blade.php --}}
<table>
    {{-- Título del reporte --}}
    <tr>
        <td colspan="8" style="text-align: center; font-weight: bold; font-size: 16px;">
            REPORTE DE PRODUCTOS EN INVENTARIO
        </td>
    </tr>
    
    {{-- Fecha de generación --}}
    <tr>
        <td colspan="8" style="text-align: center; font-style: italic;">
            Generado el: {{ date('d/m/Y H:i:s') }}
        </td>
    </tr>
    
    {{-- Espaciado --}}
    <tr><td colspan="8"></td></tr>
    
    {{-- Cabeceras --}}
    <tr>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">ID</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Nombre</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Descripción</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Precio</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Stock</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Categorías</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Ubicación</td>
        <td style="font-weight: bold; background-color: #6c757d; color: white; text-align: center; border: 1px solid #000;">Valor Total</td>
    </tr>
    
    {{-- Datos de los productos --}}
    @foreach($productos as $producto)
    <tr>
        <td style="border: 1px solid #ddd; text-align: center;">{{ $producto->id }}</td>
        <td style="border: 1px solid #ddd;">{{ $producto->nombre }}</td>
        <td style="border: 1px solid #ddd;">{{ $producto->descripcion ?? 'Sin descripción' }}</td>
        <td style="border: 1px solid #ddd; text-align: right;">
            @if($producto->precio)
                ${{ number_format($producto->precio, 2) }}
            @else
                Sin precio
            @endif
        </td>
        <td style="border: 1px solid #ddd; text-align: center;">{{ number_format($producto->stock) }}</td>
        <td style="border: 1px solid #ddd;">
            @if($producto->activeCategories && $producto->activeCategories->count() > 0)
                {{ $producto->activeCategories->pluck('nombre')->implode(', ') }}
            @else
                Sin categoría
            @endif
        </td>
        <td style="border: 1px solid #ddd;">
            @if($producto->ubicacion)
                {{ $producto->ubicacion->nombre }}
            @else
                Sin ubicación
            @endif
        </td>
        <td style="border: 1px solid #ddd; text-align: right;">
            @if($producto->precio)
                ${{ number_format($producto->precio * $producto->stock, 2) }}
            @else
                -
            @endif
        </td>
    </tr>
    @endforeach
    
    {{-- Espaciado --}}
    <tr><td colspan="8"></td></tr>
    
    {{-- Resumen de estadísticas --}}
    <tr>
        <td colspan="4" style="font-weight: bold; text-align: right;">Total de Productos:</td>
        <td style="font-weight: bold; text-align: center; background-color: #e7f3ff;">{{ number_format($productos->count()) }}</td>
        <td colspan="3"></td>
    </tr>
    
    <tr>
        <td colspan="4" style="font-weight: bold; text-align: right;">Stock Total:</td>
        <td style="font-weight: bold; text-align: center; background-color: #e7f3ff;">{{ number_format($productos->sum('stock')) }}</td>
        <td colspan="3"></td>
    </tr>
    
    <tr>
        <td colspan="4" style="font-weight: bold; text-align: right;">Valor Total del Inventario:</td>
        <td colspan="2" style="font-weight: bold; text-align: center; background-color: #e7f3ff;">
            ${{ number_format($productos->sum(function($p) { return $p->precio * $p->stock; }), 2) }}
        </td>
        <td colspan="2"></td>
    </tr>
</table>