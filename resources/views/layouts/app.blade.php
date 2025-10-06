{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Bootstrap CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        @stack('styles')

        <style>
            /* Estilos personalizados para mejorar la apariencia */
            .table-hover tbody tr:hover {
                background-color: rgba(25, 135, 84, 0.1) !important;
                transition: all 0.3s ease;
            }
            
            .btn-action {
                transition: all 0.2s ease;
            }
            
            .btn-action:hover {
                transform: scale(1.1);
            }
            
            .card {
                transition: all 0.3s ease;
            }
            
            .navbar-brand {
                font-weight: bold;
            }
            
            .alert {
                border: none;
                border-radius: 10px;
            }
            
            /* Mejorar los modales */
            .modal-content {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            }
            
            .modal-header {
                border-bottom: 1px solid rgba(255,255,255,0.2);
                border-radius: 15px 15px 0 0;
            }
            
            .modal-footer {
                border-top: 1px solid #dee2e6;
                border-radius: 0 0 15px 15px;
            }
            
            /* Mejorar formularios */
            .form-control:focus {
                border-color: #20c997;
                box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.25);
            }
            
            .is-invalid:focus {
                border-color: #dc3545;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-light">
        <x-banner />

        <div class="min-h-screen">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="container-fluid py-3">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="py-4">
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        <!-- Bootstrap JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
        
        <!-- Livewire Scripts -->
        @livewireScripts

        <script>
            // Auto-hide alerts after 5 seconds
            document.addEventListener('DOMContentLoaded', function () {
                const alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(function(alert) {
                    setTimeout(function() {
                        const bsAlert = new bootstrap.Alert(alert);
                        if (bsAlert) {
                            bsAlert.close();
                        }
                    }, 5000);
                });
            });

            // Smooth animations for hover effects
            document.addEventListener('DOMContentLoaded', function () {
                const hoverCards = document.querySelectorAll('.card');
                hoverCards.forEach(function(card) {
                    card.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-2px)';
                        this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
                    });
                    
                    card.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = '';
                    });
                });
            });

            // Confirm delete with better styling
            window.confirmDelete = function(message = '¿Estás seguro de que quieres eliminar este elemento?') {
                return confirm(message);
            };
        </script>

        <!-- Scripts pusheados desde las vistas -->
        @stack('scripts')
    </body>
</html>