<?php
// Get slug from URL path
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Find the slug (should be after 'noticias')
$slug = '';
$noticiasIndex = array_search('noticias', $pathParts);
if ($noticiasIndex !== false && isset($pathParts[$noticiasIndex + 1])) {
    $slug = $pathParts[$noticiasIndex + 1];
}

// If no slug, redirect to main news page
if (empty($slug)) {
    header('Location: ../noticias');
    exit;
}

// Default meta values
$pageTitle = 'Noticia - Calendario Cultural';
$pageDescription = 'Lee la noticia completa en nuestro portal de noticias culturales.';
$pageKeywords = 'noticias, cultura, eventos, arte';

// Load news data for meta tags
if ($slug) {
    try {
        $apiUrl = 'http://localhost/calendario-cultural/api/public/noticias/slug/' . urlencode($slug);
        $response = @file_get_contents($apiUrl);
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data && $data['success'] && $data['data']) {
                $noticia = $data['data'];
                $pageTitle = $noticia['meta_titulo'] ?? ($noticia['titulo'] . ' - Calendario Cultural');
                $pageDescription = $noticia['meta_descripcion'] ?? $noticia['resumen'] ?? $noticia['titulo'];
                $pageKeywords = $noticia['meta_keywords'] ?? (($noticia['categoria_nombre'] ?? 'cultura') . ', noticias, ' . ($noticia['ciudad_nombre'] ?? 'eventos'));
            }
        }
    } catch (Exception $e) {
        // Keep default values
    }
}

$currentPage = 'noticias';
$additionalCSS = [
    '../assets/css/noticias-page.css',
    '../assets/css/minimal-header.css'
];

// Fix base path for CSS and JS
$basePath = '../';
$additionalJS = [
    '../assets/js/noticia-detalle-clean.js'
];

// Set base path for includes
define('BASE_PATH', '../');
include '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Noticia</h1>
                <p class="text-muted mb-0">Lee la noticia completa</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="../noticias">Noticias</a></li>
                        <li class="breadcrumb-item active">Detalle</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container margin_60">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Loading -->
            <div id="loading" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>

            <!-- News Detail Container -->
            <div id="noticiaContainer" style="display: none;">
                <!-- Content loaded dynamically -->
            </div>

            <!-- Error State -->
            <div id="errorState" class="text-center py-5" style="display: none;">
                <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                <h4 class="mt-3">Noticia no encontrada</h4>
                <p class="text-muted">La noticia que buscas no existe o ha sido eliminada.</p>
                <a href="../noticias" class="btn btn-primary">Volver a noticias</a>
            </div>
        </div>

        <!-- Right Sidebar -->
        <aside class="col-lg-3">
            <!-- Search Widget -->
            <div class="widget">
                <div class="widget-title">
                    <h4>Buscar noticias</h4>
                </div>
                <div class="widget-content">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent News Widget -->
            <div class="widget">
                <div class="widget-title">
                    <h4>Noticias recientes</h4>
                </div>
                <div class="widget-content">
                    <ul class="recent_post" id="recentNews">
                        <!-- Recent news loaded dynamically -->
                    </ul>
                </div>
            </div>

            <!-- Categories Widget -->
            <div class="widget">
                <div class="widget-title">
                    <h4>Categorías</h4>
                </div>
                <div class="widget-content">
                    <ul class="cats" id="categoriasList">
                        <!-- Categories loaded dynamically -->
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
// Pass slug to JavaScript
window.noticiaSlug = '<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>';
</script>

<?php include '../includes/footer.php'; ?>