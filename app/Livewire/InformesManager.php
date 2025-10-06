<?php
// app/Livewire/InformesManager.php

namespace App\Livewire;

use App\Models\Entrada;
use App\Models\Salida;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Customer;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InformesManager extends Component
{
    public $fechaInicio;
    public $fechaFin;
    public $tipoFiltro = 'mes'; // mes, año, personalizado
    
    // Propiedades para estadísticas generales
    public $totalEntradas;
    public $totalSalidas;
    public $cantidadTotalEntradas;
    public $cantidadTotalSalidas;
    public $valorTotalEntradas;
    public $valorTotalSalidas;
    
    // Datos para gráficos
    public $entradasPorProducto = []; // Cambiado de entradasPorProveedor a entradasPorProducto
    public $salidasPorProducto = []; // Cambiado de salidasPorMes a salidasPorProducto
    public $topProductosEntradas = [];
    public $topProductosSalidas = [];

    public function mount()
    {
        // Establecer fecha por defecto (último mes)
        $this->fechaFin = now()->format('Y-m-d');
        $this->fechaInicio = now()->subMonth()->format('Y-m-d');
        $this->actualizarFechas();
    }

    public function updatedTipoFiltro()
    {
        $this->actualizarFechas();
    }

    public function actualizarFechas()
    {
        switch ($this->tipoFiltro) {
            case 'mes':
                $this->fechaInicio = now()->startOfMonth()->format('Y-m-d');
                $this->fechaFin = now()->endOfMonth()->format('Y-m-d');
                break;
            case 'año':
                $this->fechaInicio = now()->startOfYear()->format('Y-m-d');
                $this->fechaFin = now()->endOfYear()->format('Y-m-d');
                break;
            case 'personalizado':
                // Mantener las fechas actuales
                break;
        }
        
        $this->cargarDatos();
    }

    public function updatedFechaInicio()
    {
        if ($this->tipoFiltro === 'personalizado') {
            $this->cargarDatos();
        }
    }

    public function updatedFechaFin()
    {
        if ($this->tipoFiltro === 'personalizado') {
            $this->cargarDatos();
        }
    }

    public function cargarDatos()
    {
        $fechaInicio = Carbon::parse($this->fechaInicio)->startOfDay();
        $fechaFin = Carbon::parse($this->fechaFin)->endOfDay();

        // Estadísticas generales de Entradas
        $entradas = Entrada::whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->where('estado', true);
        
        $this->totalEntradas = $entradas->count();
        $this->cantidadTotalEntradas = $entradas->sum('cantidad');
        
        // Calcular valor total de entradas (basado en precio actual de productos)
        $this->valorTotalEntradas = $entradas->with('producto')->get()->sum(function($entrada) {
            return $entrada->cantidad * ($entrada->producto->precio ?? 0);
        });

        // Estadísticas generales de Salidas
        $salidas = Salida::whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->where('estado', true);
        
        $this->totalSalidas = $salidas->count();
        $this->cantidadTotalSalidas = $salidas->sum('cantidad');
        
        // Calcular valor total de salidas
        $this->valorTotalSalidas = $salidas->with('producto')->get()->sum(function($salida) {
            return $salida->cantidad * ($salida->producto->precio ?? 0);
        });

        // Datos para gráfico de pastel - Entradas por Producto
        $this->entradasPorProducto = Entrada::select('products.nombre as producto', 
                DB::raw('SUM(entradas.cantidad) as total_cantidad'))
            ->join('products', 'entradas.id_productos', '=', 'products.id')
            ->whereBetween('entradas.created_at', [$fechaInicio, $fechaFin])
            ->where('entradas.estado', true)
            ->groupBy('products.id', 'products.nombre')
            ->orderBy('total_cantidad', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->producto,
                    'value' => (int) $item->total_cantidad
                ];
            })
            ->toArray();

        // Datos para gráfico de barras - Salidas por Producto (TOP 10)
        $this->salidasPorProducto = Salida::select('products.nombre as producto', 
                DB::raw('SUM(salidas.cantidad) as total_cantidad'))
            ->join('products', 'salidas.id_productos', '=', 'products.id')
            ->whereBetween('salidas.created_at', [$fechaInicio, $fechaFin])
            ->where('salidas.estado', true)
            ->whereNull('salidas.deleted_at')
            ->groupBy('products.id', 'products.nombre')
            ->orderBy('total_cantidad', 'desc')
            ->limit(10) // Limitamos a 10 productos para que el gráfico no se vea saturado
            ->get()
            ->map(function($item) {
                return [
                    'label' => $item->producto,
                    'value' => (int) $item->total_cantidad
                ];
            })
            ->toArray();

        // Top productos con más entradas
        $this->topProductosEntradas = Entrada::select('products.nombre as producto', 
                DB::raw('SUM(entradas.cantidad) as total_cantidad'))
            ->join('products', 'entradas.id_productos', '=', 'products.id')
            ->whereBetween('entradas.created_at', [$fechaInicio, $fechaFin])
            ->where('entradas.estado', true)
            ->groupBy('products.id', 'products.nombre')
            ->orderBy('total_cantidad', 'desc')
            ->limit(5)
            ->get()
            ->toArray();

        // Top productos con más salidas
        $this->topProductosSalidas = Salida::select('products.nombre as producto', 
                DB::raw('SUM(salidas.cantidad) as total_cantidad'))
            ->join('products', 'salidas.id_productos', '=', 'products.id')
            ->whereBetween('salidas.created_at', [$fechaInicio, $fechaFin])
            ->where('salidas.estado', true)
            ->groupBy('products.id', 'products.nombre')
            ->orderBy('total_cantidad', 'desc')
            ->limit(5)
            ->get()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.informes-manager');
    }
}