<?php
$pageTitle = 'Noticias - Calendario Cultural';
$pageDescription = 'Mantente informado sobre las últimas noticias culturales, eventos y actividades de tu región.';
$pageKeywords = 'noticias culturales, eventos, actividades, arte, cultura, actualidad cultural';
$currentPage = 'noticias';
$additionalCSS = [
    'assets/css/noticias-page.css',
    'assets/css/fix-categories.css'
];
$additionalJS = [
    'assets/js/noticias.js'
];

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Noticias Culturales</h1>
                <p class="text-muted mb-0">Mantente informado sobre la actualidad cultural</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>">Inicio</a></li>
                        <li class="breadcrumb-item active">Noticias</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<main>
    <div class="container margin_60">
        <div class="row">
            <aside class="col-lg-3 add_bottom_30">
                <div class="widget">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar noticias..." id="searchInput">
                        <input type="submit" value="" id="searchBtn">
                    </div>
                </div>

                <hr>

                <!-- Location Filters -->
                <div id="filters_col">
                    <a data-bs-toggle="collapse" href="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters" id="filters_col_bt">Filtros <i class="bi bi-funnel"></i></a>
                    <div class="collapse show" id="collapseFilters">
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

                <hr>

                <!-- Categories -->
                <div class="box_style_cat">
                    <a data-bs-toggle="collapse" href="#collapseLocation" aria-expanded="true" aria-controls="collapseLocation" id="location_filter_bt">
                        <i class="bi bi-funnel"></i>Categorías
                    </a>
                    <ul id="cat_nav">
                        <li><a href="#" id="active" style="color: #333 !important;"><i class="bi bi-newspaper"></i>Todas las noticias <span id="totalNoticias">(0)</span></a></li>
                    </ul>
                </div>


            </aside>

            <div class="col-lg-9">
                <!-- Loading -->
                <div id="loading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>

                <div class="box_style_1" id="noticiasContainer">
                    <!-- Noticias cargadas dinámicamente -->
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
</main>

<?php include 'includes/footer.php'; ?>