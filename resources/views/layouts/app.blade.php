<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Mi Portafolio') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Estilos personalizados -->
    <style>
        .navbar {
            margin-bottom: 2rem;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="http://localhost:3000/" target="_blank">Mi Portafolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" 
                           href="{{ route('admin.projects.index') }}">Proyectos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="footer mt-auto py-3 bg-light">
        <div class="container text-center">
            <span class="text-muted">© {{ date('Y') }} Mi Portafolio. Todos los derechos reservados.</span>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Estado inicial del panel de administración (oculto)
            let adminPanelVisible = false;
            const adminPanel = document.createElement('div');
            
            // Crear y configurar el panel de administración
            adminPanel.className = 'admin-panel';
            adminPanel.innerHTML = `
                <div class="position-fixed top-50 start-50 translate-middle bg-white p-4 rounded shadow" style="z-index: 1050; display: none;">
                    <h4 class="mb-3">Panel de Administración</h4>
                    <div class="list-group">
                        <a href="{{ route('admin.projects.create') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-plus"></i> Nuevo Proyecto
                        </a>
                        <a href="{{ route('admin.projects.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-list"></i> Gestionar Proyectos
                        </a>
                    </div>
                    <button class="btn btn-secondary mt-3 w-100" onclick="toggleAdminPanel()">
                        Cerrar
                    </button>
                </div>
                <div class="modal-backdrop fade" style="display: none;"></div>
            `;
            
            document.body.appendChild(adminPanel);
            
            const panel = adminPanel.querySelector('.position-fixed');
            const backdrop = adminPanel.querySelector('.modal-backdrop');
            
            // Función para mostrar/ocultar el panel
            window.toggleAdminPanel = function() {
                adminPanelVisible = !adminPanelVisible;
                if (adminPanelVisible) {
                    panel.style.display = 'block';
                    backdrop.style.display = 'block';
                    backdrop.classList.add('show');
                } else {
                    panel.style.display = 'none';
                    backdrop.style.display = 'none';
                    backdrop.classList.remove('show');
                }
            };
            
            // Evento de teclas (Ctrl + Alt + A)
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey && e.altKey && e.key.toLowerCase() === 'a') {
                    e.preventDefault(); // Prevenir comportamiento por defecto
                    toggleAdminPanel();
                }
            });
            
            // Cerrar al hacer clic en el backdrop
            backdrop.addEventListener('click', toggleAdminPanel);
        });
    </script>

    <style>
        .admin-panel .modal-backdrop {
            opacity: 0.5;
        }
        
        .admin-panel .position-fixed {
            width: 90%;
            max-width: 400px;
        }
        
        .admin-panel .list-group-item {
            transition: all 0.2s;
        }
        
        .admin-panel .list-group-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
</body>
</html>
