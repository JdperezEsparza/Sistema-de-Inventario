<?php
// app/Livewire/ReportesProductos.php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Models\Ubicacion;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductosReportExport;

class ReportesProductos extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $ubicacionFilter = '';
    public $orderBy = 'nombre';
    public $orderDirection = 'asc';

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'ubicacionFilter' => ['except' => ''],
        'orderBy' => ['except' => 'nombre'],
        'orderDirection' => ['except' => 'asc']
    ];

    public function render()
    {
        // Validar campos de ordenamiento permitidos
        $allowedOrderFields = ['id', 'nombre', 'precio', 'stock', 'created_at'];
        if (!in_array($this->orderBy, $allowedOrderFields)) {
            $this->orderBy = 'nombre';
        }

        if (!in_array($this->orderDirection, ['asc', 'desc'])) {
            $this->orderDirection = 'asc';
        }

        // Query base: productos activos con stock mayor a 0
        $query = Product::active()
            ->with(['activeCategories', 'ubicacion'])
            ->where('stock', '>', 0);

        // Aplicar filtro de búsqueda
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                  ->orWhere('precio', 'like', '%' . $this->search . '%')
                  ->orWhere('stock', 'like', '%' . $this->search . '%');
            });
        }

        // Filtro por categoría
        if ($this->categoryFilter) {
            $query->whereHas('activeCategories', function ($q) {
                $q->where('categories.id', $this->categoryFilter);
            });
        }

        // Filtro por ubicación
        if ($this->ubicacionFilter) {
            if ($this->ubicacionFilter === 'sin_ubicacion') {
                $query->whereNull('ubicacion_id');
            } else {
                $query->where('ubicacion_id', $this->ubicacionFilter);
            }
        }

        // Aplicar ordenamiento
        $query->orderBy($this->orderBy, $this->orderDirection);

        // Paginación
        $productos = $query->paginate(10);

        // Obtener categorías y ubicaciones para filtros
        $categorias = Category::active()->orderBy('nombre')->get();
        $ubicaciones = Ubicacion::active()->orderBy('nombre')->get();

        // Estadísticas rápidas
        $totalProductos = Product::active()->where('stock', '>', 0)->count();
        $valorTotalInventario = Product::active()
            ->where('stock', '>', 0)
            ->selectRaw('SUM(precio * stock) as total')
            ->value('total') ?? 0;
        $stockTotal = Product::active()
            ->where('stock', '>', 0)
            ->sum('stock');

        return view('livewire.reportes-productos', compact(
            'productos',
            'categorias',
            'ubicaciones',
            'totalProductos',
            'valorTotalInventario',
            'stockTotal'
        ));
    }

    // Métodos para actualizar filtros
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingUbicacionFilter()
    {
        $this->resetPage();
    }

    public function updatingOrderBy()
    {
        $this->resetPage();
    }

    public function updatingOrderDirection()
    {
        $this->resetPage();
    }

    // Método para cambiar ordenamiento
    public function sortBy($field)
    {
        if ($this->orderBy === $field) {
            $this->orderDirection = $this->orderDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->orderBy = $field;
            $this->orderDirection = 'asc';
        }
    }

    // Métodos para limpiar filtros
    public function clearFilters()
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->ubicacionFilter = '';
        $this->orderBy = 'nombre';
        $this->orderDirection = 'asc';
        $this->resetPage();
    }

    public function clearCategoryFilter()
    {
        $this->categoryFilter = '';
        $this->resetPage();
    }

    public function clearUbicacionFilter()
    {
        $this->ubicacionFilter = '';
        $this->resetPage();
    }

    // Método para obtener los productos filtrados sin paginación
    private function getFilteredProducts()
    {
        $query = Product::active()
            ->with(['activeCategories', 'ubicacion'])
            ->where('stock', '>', 0);

        // Aplicar filtros
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->search . '%')
                  ->orWhere('precio', 'like', '%' . $this->search . '%')
                  ->orWhere('stock', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            $query->whereHas('activeCategories', function ($q) {
                $q->where('categories.id', $this->categoryFilter);
            });
        }

        if ($this->ubicacionFilter) {
            if ($this->ubicacionFilter === 'sin_ubicacion') {
                $query->whereNull('ubicacion_id');
            } else {
                $query->where('ubicacion_id', $this->ubicacionFilter);
            }
        }

        return $query->orderBy($this->orderBy, $this->orderDirection)->get();
    }

    // Método para exportación a Excel
    public function exportarExcel()
    {
        try {
            $productos = $this->getFilteredProducts();
            
            if ($productos->isEmpty()) {
                session()->flash('message', 'No hay productos para exportar con los filtros aplicados');
                return;
            }

            $filename = 'reporte_productos_' . date('Y-m-d_H-i-s') . '.xlsx';
            
            return Excel::download(new ProductosReportExport($productos), $filename);
            
        } catch (\Exception $e) {
            session()->flash('message', 'Error al generar el archivo Excel: ' . $e->getMessage());
        }
    }

    // Método para exportación a PDF
    public function exportarPdf()
    {
        try {
            $productos = $this->getFilteredProducts();
            
            if ($productos->isEmpty()) {
                session()->flash('message', 'No hay productos para exportar con los filtros aplicados');
                return;
            }

            // Estadísticas para el PDF
            $estadisticas = [
                'totalProductos' => $productos->count(),
                'stockTotal' => $productos->sum('stock'),
                'valorTotal' => $productos->sum(function($p) { 
                    return $p->precio * $p->stock; 
                })
            ];

            $pdf = \PDF::loadView('exports.productos-pdf', [
                'productos' => $productos,
                'estadisticas' => $estadisticas,
                'filtros' => [
                    'search' => $this->search,
                    'categoryFilter' => $this->categoryFilter,
                    'ubicacionFilter' => $this->ubicacionFilter
                ]
            ]);

            $filename = 'reporte_productos_' . date('Y-m-d_H-i-s') . '.pdf';
            
            return response()->streamDownload(function() use ($pdf) {
                echo $pdf->output();
            }, $filename);
            
        } catch (\Exception $e) {
            session()->flash('message', 'Error al generar el archivo PDF: ' . $e->getMessage());
        }
    }
}