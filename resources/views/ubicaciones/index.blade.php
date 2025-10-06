{{-- resources/views/ubicaciones/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-semibold text-dark mb-0">
                <i class="fas fa-map-marker-alt me-2 text-info"></i>
                {{ __('Ubicaciones') }}
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Ubicaciones</li>
                </ol>
            </nav>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="bg-white overflow-hidden shadow-sm rounded">
                    <div class="p-4">
                        @livewire('ubicaciones-manager')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>