<?php
require_once 'app-config.php';

// Add cache busting for production
if (IS_PRODUCTION) {
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
}

$pageTitle = 'Calendario Cultural - Eventos y Centros Culturales';
$pageDescription = 'Descubre los mejores eventos culturales y centros de arte de tu región. Conectamos a las personas con la riqueza cultural.';
$pageKeywords = 'eventos culturales, centros culturales, arte, cultura, música, teatro, exposiciones';
$currentPage = 'inicio';
$additionalCSS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
    'assets/css/fix-categories.css'
];
$additionalJS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    'assets/js/app-enhanced.js'
];

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Eventos Culturales</h1>
                <p class="text-muted mb-0">Descubre la mejor cultura de tu región</p>
            </div>
            <div class="col-md-6 text-end">
                <div>
                    Publicidad
                </div>
                <div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->

<div class="container margin_60">
    <div class="row">
        <!-- Left Sidebar -->
        <aside class="col-lg-3">
            <!-- Location Filters -->
            <div id="filters_col">
                <a data-bs-toggle="collapse" href="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters" id="filters_col_bt">Filtros <i class="bi bi-funnel"></i></a>
                <div class="collapse show" id="collapseFilters">
                    <div class="filter_type">
                        <h6>País</h6>
                        <select id="paisSelectorFilter" class="form-select mb-3">
                            <option value="">Todos los países</option>
                        </select>
                        <h6>Provincia</h6>
                        <select id="provinciaSelector" class="form-select mb-3">
                            <option value="">Todas las provincias</option>
                        </select>
                        <h6>Ciudad</h6>
                        <select id="ciudadSelector" class="form-select">
                            <option value="">Todas las ciudades</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Publicidad -->
            <div id="filters_col">
                <div class="collapse show" id="collapseFilters">
                    <div class="filter_type">
                        <h6>Publicidad</h6>
                        <div id="filters_col">  </div>
                    </div>                    
                </div>
            </div>

            <!-- Categories -->
            <div class="box_style_cat">
                <a data-bs-toggle="collapse" href="#collapseLocation" aria-expanded="true" aria-controls="collapseLocation" id="location_filter_bt">
                    <i class="bi bi-funnel"></i>Categorias
                </a>
                <ul id="cat_nav">
                    <li><a href="#" id="active"><i class="bi bi-calendar-event"></i>Todos los eventos <span id="totalEventos">(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-music-note"></i>Música <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-palette"></i>Arte <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-camera"></i>Fotografía <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-book"></i>Literatura <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-film"></i>Cine <span>(0)</span></a></li>
                </ul>
            </div>
        </aside>
        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Map -->
            <div class="collapse show" id="collapseMap">
                <div id="map" style="height: 400px; border-radius: 8px; margin-bottom: 20px;"></div>
            </div>
            
            <!-- Tools -->
            <div id="tools">
                <div class="row align-items-center">
                    <div class="col-md-8 col-sm-8">
                        <div class="search_bar_list">
                            <input type="text" class="form-control" placeholder="Buscar eventos..." id="searchInput">
                            <input type="submit" value="" id="searchBtn">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 text-end">
                        <a href="#" class="bt_filters" data-view="grid"><i class="bi bi-grid"></i></a>
                        <a href="#" class="bt_filters" data-view="list"><i class="bi bi-list"></i></a>
                        <a href="#" class="bt_filters active" data-view="map"><i class="bi bi-map"></i></a>
                    </div>
                </div>
            </div>
            <!-- Loading -->
            <div id="loading" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>
            <!-- Events Container -->
            <div id="eventosContainer">
                <!-- Contenido inicial mientras carga JavaScript -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando eventos...</span>
                    </div>
                    <p class="mt-3 text-muted">Cargando eventos culturales...</p>
                </div>
            </div>
            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-4" id="paginacionContainer" style="display: none;">
                <ul class="pagination justify-content-center" id="paginacion">
                    <!-- Paginación generada dinámicamente -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>