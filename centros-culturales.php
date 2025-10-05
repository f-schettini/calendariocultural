<?php
$pageTitle = 'Centros Culturales - Calendario Cultural';
$pageDescription = 'Descubre los espacios culturales más importantes de tu región. Museos, teatros, bibliotecas y más.';
$pageKeywords = 'centros culturales, museos, teatros, bibliotecas, galerías, espacios culturales';
$currentPage = 'centros-culturales';
$additionalCSS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
    'assets/css/centros-culturales-fixes.css',
    'assets/css/minimal-header.css',
    'assets/css/fix-categories.css'
];
$additionalJS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    'assets/js/centros-culturales.js'
];

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Centros Culturales</h1>
                <p class="text-muted mb-0">Descubre los espacios culturales más importantes</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="<?php echo rtrim($basePath, '/'); ?>/">Inicio</a></li>
                        <li class="breadcrumb-item active">Centros Culturales</li>
                    </ol>
                </nav>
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
                <a data-bs-toggle="collapse" href="#collapseLocation" aria-expanded="true" aria-controls="collapseLocation" id="location_filter_bt">
                    <i class="bi bi-geo-alt"></i>Ubicación
                </a>
                <div class="collapse show" id="collapseLocation">
                    <div class="filter_type">
                        <h6>País</h6>
                        <select id="paisSelector" class="form-select mb-3">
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

            <!-- Type Filters -->
            <div class="box_style_cat">
                <ul id="cat_nav">
                    <li><a href="#" id="active"><i class="bi bi-building"></i>Todos los centros <span id="totalCentros">(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-palette"></i>Museos <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-music-note"></i>Teatros <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-book"></i>Bibliotecas <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-camera"></i>Galerías <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-film"></i>Cines <span>(0)</span></a></li>
                </ul>
            </div>            
        </aside>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Map View (Always Visible) -->
            <div id="mapContainer">
                <div id="map" style="height: 400px; border-radius: 8px; margin-bottom: 20px;"></div>
            </div>

            <!-- Tools -->
            <div id="tools">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md-4 col-sm-4 text-center">
                        <span class="results_found">Encontrados <strong id="resultCount">0</strong> centros culturales</span>
                    </div>
                    <div class="col-md-4 col-sm-4 text-end">
                        <a href="#" class="bt_filters" data-view="grid" onclick="toggleViewMode('grid')"><i class="bi bi-grid"></i></a>
                        <a href="#" class="bt_filters active" data-view="list" onclick="toggleViewMode('list')"><i class="bi bi-list"></i></a>
                    </div>
                </div>
            </div>

            <!-- Loading -->
            <div id="loading" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>

            <!-- Centers Container -->
            <div id="centrosContainer">
                <!-- Contenido inicial mientras carga JavaScript -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando centros culturales...</span>
                    </div>
                    <p class="mt-3 text-muted">Cargando centros culturales...</p>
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