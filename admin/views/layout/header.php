<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <button class="btn btn-outline-light me-3" type="button" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand" href="<?= BASE_URL ?>dashboard">
                <img src="<?= ASSETS_URL ?>img/logo-260.png" alt="Logo" height="30" class="me-2">
                <?= SITE_NAME ?>
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>?page=logout">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Sidebar colapsable -->
    <nav class="col-md-3 col-lg-2 bg-light sidebar position-fixed" id="sidebar" style="top: 56px; height: calc(100vh - 56px); overflow-y: auto; transition: transform 0.3s ease;">
        <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>dashboard">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-calendar-event"></i> Eventos
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>eventos">Eventos</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>categorias-eventos">Categorías Eventos</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>eventos-recurrencia">Recurrencia Eventos</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-newspaper"></i> Noticias
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>noticias">Noticias</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>categorias-noticias">Categorías Noticias</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>tags">Tags</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-building"></i> Centros Culturales
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>centros">Centros Culturales</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>tipos-centros">Tipos Centros</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>organizadores">
                                <i class="bi bi-people"></i> Organizadores
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>imagenes">
                                <i class="bi bi-image"></i> Imágenes
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-geo-alt"></i> Ubicación
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>paises">Países</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>provincias">Provincias</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>ciudades">Ciudades</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-gear"></i> Usuarios y Roles
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>usuarios">Usuarios</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>roles">Roles</a></li>
                            </ul>
                        </li>

                    </ul>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <main class="col-12 px-md-4" id="main-content" style="margin-left: 16.666667%; transition: margin-left 0.3s ease;">
                <div class="pt-3 pb-2 mb-3">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php
                            $messages = [
                                'created' => 'Registro creado exitosamente',
                                'updated' => 'Registro actualizado exitosamente',
                                'deleted' => 'Registro eliminado exitosamente'
                            ];
                            echo $messages[$_GET['success']] ?? 'Operación exitosa';
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>