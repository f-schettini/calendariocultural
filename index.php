<?php
$pageTitle = 'Calendario Cultural - Eventos y Centros Culturales';
$pageDescription = 'Descubre los mejores eventos culturales y centros de arte de tu región. Conectamos a las personas con la riqueza cultural.';
$pageKeywords = 'eventos culturales, centros culturales, arte, cultura, música, teatro, exposiciones';
$currentPage = 'inicio';
$additionalJS = [
    'assets/js/app.js',
    'assets/js/city-theme-enhanced.js'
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
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Eventos</li>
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
            <!-- Categories -->
            <div class="box_style_cat">
                <ul id="cat_nav">
                    <li><a href="#" id="active"><i class="bi bi-calendar-event"></i>Todos los eventos <span id="totalEventos">(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-music-note"></i>Música <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-palette"></i>Arte <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-camera"></i>Fotografía <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-book"></i>Literatura <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-film"></i>Cine <span>(0)</span></a></li>
                    <li><a href="#"><i class="bi bi-building"></i>Arquitectura <span>(0)</span></a></li>
                </ul>
            </div>

            <!-- Filters -->
            <div id="filters_col">
                <a data-bs-toggle="collapse" href="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters" id="filters_col_bt">
                    <i class="bi bi-funnel"></i>Filtros
                </a>
                <div class="collapse show" id="collapseFilters">
                    <div class="filter_type">
                        <h6>Precio</h6>
                        <input type="text" id="range" name="range" value="">
                    </div>
                    <div class="filter_type">
                        <h6>Rating</h6>
                        <ul>
                            <li>
                                <label class="container_check">
                                    <span class="rating">
                                        <i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i><i class="bi bi-star-fill voted"></i>
                                    </span>
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                </label>
                            </li>
                        </ul>
                    </div>
                    <div class="filter_type">
                        <h6>Fecha</h6>
                        <input type="date" id="fechaFiltro" class="form-control">
                    </div>
                </div>
            </div>

            <!-- Help Box -->
            <div class="box_style_2 d-none d-sm-block">
                <i class="bi bi-headset"></i>
                <h4>¿Necesitas <span>Ayuda?</span></h4>
                <a href="tel://+593999999999" class="phone">+593 99 999 9999</a>
                <small>Lunes a Viernes 9:00am - 6:00pm</small>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Tools -->
            <div id="tools">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md-3 col-sm-4">
                        <div class="styled-select-filters">
                            <select id="paisSelector" class="form-select">
                                <option value="">Todos los países</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-4">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-primary kt-btn active" id="btnDestacados">
                                <i class="bi bi-star me-2"></i>Destacados
                            </button>
                            <button type="button" class="btn btn-light kt-btn" id="btnTodos">
                                <i class="bi bi-calendar-event me-2"></i>Todos
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-4 text-end">
                        <a href="#" class="bt_filters" data-view="grid"><i class="bi bi-grid"></i></a>
                        <a href="#" class="bt_filters active" data-view="list"><i class="bi bi-list"></i></a>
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
                <!-- Eventos cargados dinámicamente -->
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