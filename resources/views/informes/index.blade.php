{{-- resources/views/informes/index.blade.php --}}

<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informes y Estadísticas</h3>
                    </div>
                    <div class="card-body">
                        @livewire('informes-manager')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>