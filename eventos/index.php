<?php
// Get slug from URL path
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Find the slug (should be after 'eventos')
$slug = '';
$eventosIndex = array_search('eventos', $pathParts);
if ($eventosIndex !== false && isset($pathParts[$eventosIndex + 1])) {
    $slug = $pathParts[$eventosIndex + 1];
}

// If no slug, redirect to main page
if (empty($slug)) {
    header('Location: ../');
    exit;
}

// Default meta values
$pageTitle = 'Evento - Calendario Cultural';
$pageDescription = 'Descubre este evento cultural y toda su información.';
$pageKeywords = 'evento, cultura, arte, espectáculo';

// Load event data for meta tags
if ($slug) {
    try {
        $apiUrl = 'http://localhost/calendario-cultural/api/public/eventos';
        $response = @file_get_contents($apiUrl);
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data && $data['success'] && $data['data']) {
                foreach ($data['data'] as $evento) {
                    if (($evento['meta_slug'] ?? $evento['slug'] ?? '') === $slug) {
                        $pageTitle = $evento['meta_titulo'] ?? ($evento['titulo'] . ' - Calendario Cultural');
                        $pageDescription = $evento['meta_descripcion'] ?? $evento['resumen'] ?? $evento['titulo'];
                        $pageKeywords = $evento['meta_keywords'] ?? (($evento['categoria_nombre'] ?? 'cultura') . ', evento, ' . ($evento['ciudad_nombre'] ?? 'arte'));
                        break;
                    }
                }
            }
        }
    } catch (Exception $e) {
        // Keep default values
    }
}

$currentPage = 'eventos';
$additionalCSS = [
    '../assets/css/style.css',
    '../assets/css/minimal-header.css'
];
$additionalJS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    '../assets/js/evento-detalle-clean.js'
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
                <h1 class="h3 mb-0">Evento</h1>
                <p class="text-muted mb-0">Información detallada del evento</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="../">Eventos</a></li>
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

            <!-- Event Detail Container -->
            <div id="eventoContainer" style="display: none;">
                <!-- Content loaded dynamically -->
            </div>

            <!-- Error State -->
            <div id="errorState" class="text-center py-5" style="display: none;">
                <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                <h4 class="mt-3">Evento no encontrado</h4>
                <p class="text-muted">El evento que buscas no existe o ha sido eliminado.</p>
                <a href="../" class="btn btn-primary">Volver a eventos</a>
            </div>
        </div>

        <!-- Right Sidebar -->
        <aside class="col-lg-3">
            <!-- Event Info Widget -->
            <div class="widget">
                <div class="widget-title">
                    <h4>Información del evento</h4>
                </div>
                <div class="widget-content" id="eventInfo">
                    <!-- Event info loaded dynamically -->
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
// Pass slug to JavaScript
window.eventoSlug = '<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>';
</script>

<?php include '../includes/footer.php'; ?>