<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\EntradasManager;
use App\Models\Product;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
   Route::get('/productos', function () {
    return view('products.index');
})->name('products.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/proveedores', function () {
        return view('suppliers.index');
    })->name('suppliers.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/clientes', function () {
        return view('customers.index');
    })->name('customers.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/entradas', function () {
        return view('entradas.index');
    })->name('entradas.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/salidas', function () {
        return view('salidas.index');
    })->name('salidas.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/categorias', function () {
        return view('categories.index');
    })->name('categories.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/ubicaciones', function () {
        return view('ubicaciones.index');
    })->name('ubicaciones.index');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/reportes/productos', function () {
        return view('reportes.productos.index');
    })->name('reportes.productos');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/informes', function () {
        return view('informes.index');
    })->name('informes.index');
});
