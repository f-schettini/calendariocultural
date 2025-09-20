<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/calendariocultural-style.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/custom-theme.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle collapsible menu items
        const collapseElements = document.querySelectorAll('[data-bs-toggle="collapse"]');
        collapseElements.forEach(element => {
            const targetSelector = element.getAttribute('data-bs-target');
            const target = document.querySelector(targetSelector);
            const chevron = element.querySelector('.bi-chevron-down, .bi-chevron-up');
            
            if (target) {
                // Initialize Bootstrap Collapse
                const bsCollapse = new bootstrap.Collapse(target, {
                    toggle: false
                });
                
                // Handle click events
                element.addEventListener('click', function(e) {
                    e.preventDefault();
                    bsCollapse.toggle();
                });
                
                // Update chevron icon on state changes
                if (chevron) {
                    target.addEventListener('shown.bs.collapse', () => {
                        chevron.classList.remove('bi-chevron-down');
                        chevron.classList.add('bi-chevron-up');
                    });
                    target.addEventListener('hidden.bs.collapse', () => {
                        chevron.classList.remove('bi-chevron-up');
                        chevron.classList.add('bi-chevron-down');
                    });
                }
            }
        });
    });
    
    // Toggle user dropdown menu
    function toggleUserMenu() {
        const menu = document.getElementById('userMenu');
        if (menu.style.display === 'none' || menu.style.display === '') {
            menu.style.display = 'block';
            menu.classList.add('show');
        } else {
            menu.style.display = 'none';
            menu.classList.remove('show');
        }
    }
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.dropdown');
        const menu = document.getElementById('userMenu');
        if (!dropdown.contains(event.target)) {
            menu.style.display = 'none';
            menu.classList.remove('show');
        }
    });
    </script>
</head>
<body>
    <!-- Header -->
    <div class="kt-header">
        <div class="container-fluid d-flex align-items-center justify-content-between h-100">
            <div class="d-flex align-items-center">
                <button class="btn btn-icon btn-sm me-3" id="kt-sidebar-toggle">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <button class="btn btn-icon btn-sm me-3 d-lg-none" id="kt-sidebar-mobile-toggle">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>dashboard">
                    <img src="<?= BASE_URL ?>img/logo-260.png" alt="Logo" height="35">
                </a>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <input type="text" class="form-control form-control-sm" id="kt-search" placeholder="Buscar..." style="width: 200px;">
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm d-flex align-items-center" type="button" id="userDropdown" onclick="toggleUserMenu()">
                        <div class="symbol symbol-35px me-2">
                            <div class="symbol-label bg-primary text-white fw-bold">
                                <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                            </div>
                        </div>
                        <span class="fw-semibold"><?= $_SESSION['user_name'] ?></span>
                        <i class="bi bi-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" id="userMenu" style="display: none;">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>?page=logout">
                            <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="kt-sidebar" id="kt-sidebar">
        <div class="py-4">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= BASE_URL ?>index.php">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <div class="px-3 py-2">
                        <span class="text-muted text-uppercase fs-7 fw-bold">Gestión</span>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#eventosSubmenu" aria-expanded="false">
                        <i class="bi bi-calendar-event"></i> Eventos
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="eventosSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=eventos">
                                    <i class="bi bi-calendar-event"></i> Eventos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=categorias-eventos">
                                    <i class="bi bi-tags"></i> Categorías
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#noticiasSubmenu" aria-expanded="false">
                        <i class="bi bi-newspaper"></i> Noticias
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="noticiasSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=noticias">
                                    <i class="bi bi-newspaper"></i> Noticias
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=categorias-noticias">
                                    <i class="bi bi-bookmark"></i> Categorías
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#centrosSubmenu" aria-expanded="false">
                        <i class="bi bi-building"></i> C. Culturales
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="centrosSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=centros">
                                    <i class="bi bi-building"></i> Centros
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=tipos-centros">
                                    <i class="bi bi-building-gear"></i> Tipos
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                

                
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>index.php?page=imagenes">
                        <i class="bi bi-image"></i> Imágenes
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <div class="px-3 py-2">
                        <span class="text-muted text-uppercase fs-7 fw-bold">Configuración</span>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#geoSubmenu" aria-expanded="false">
                        <i class="bi bi-globe"></i> Ubicación
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="geoSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=paises">
                                    <i class="bi bi-flag"></i> Países
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=provincias">
                                    <i class="bi bi-map"></i> Provincias
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=ciudades">
                                    <i class="bi bi-geo-alt"></i> Ciudades
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#usuariosSubmenu" aria-expanded="false">
                        <i class="bi bi-people"></i> Usuarios
                        <i class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="usuariosSubmenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=usuarios">
                                    <i class="bi bi-person-gear"></i> Usuarios
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>index.php?page=roles">
                                    <i class="bi bi-shield-check"></i> Roles y Permisos
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="kt-content" id="kt-content">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show kt-animate">
                <i class="bi bi-check-circle me-2"></i>
                <?php
                $messages = [
                    'created' => 'Registro creado exitosamente',
                    'updated' => 'Registro actualizado exitosamente',
                    'deleted' => 'Registro eliminado exitosamente',
                    'duplicated' => 'Evento duplicado exitosamente'
                ];
                echo $messages[$_GET['success']] ?? 'Operación exitosa';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show kt-animate">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php
                $errorMessages = [
                    'not_found' => 'Registro no encontrado',
                    'missing_id' => 'ID requerido',
                    'delete_failed' => 'Error al eliminar el registro',
                    'duplicate_failed' => 'Error al duplicar el evento'
                ];
                echo $errorMessages[$_GET['error']] ?? 'Ha ocurrido un error';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>