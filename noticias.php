<?php
$pageTitle = 'Noticias - Calendario Cultural';
$pageDescription = 'Mantente informado sobre las últimas noticias culturales, eventos y actividades de tu región.';
$pageKeywords = 'noticias culturales, eventos, actividades, arte, cultura, actualidad cultural';
$currentPage = 'noticias';
$additionalCSS = [
    'assets/css/noticias-page.css'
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
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button" id="searchBtn"><i class="bi bi-search"></i></button>
                        </span>
                    </div>
                </div>

                <hr>

                <div class="widget" id="cat_blog">
                    <h4>Categorías</h4>
                    <ul id="categoriasList">
                        <li><a href="#" data-categoria="">Todas las categorías</a></li>
                    </ul>
                </div>

                <hr>

                <div class="widget">
                    <h4>Noticias Recientes</h4>
                    <ul class="recent_post" id="recentNews">
                        <!-- Noticias recientes cargadas dinámicamente -->
                    </ul>
                </div>

                <hr>

                <div class="widget tags">
                    <h4>Tags</h4>
                    <div id="tagsList">
                        <!-- Tags cargados dinámicamente -->
                    </div>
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