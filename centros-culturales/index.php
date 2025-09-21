<?php
// Get slug from URL path
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Find the slug (should be after 'centros-culturales')
$slug = '';
$centrosIndex = array_search('centros-culturales', $pathParts);
if ($centrosIndex !== false && isset($pathParts[$centrosIndex + 1])) {
    $slug = $pathParts[$centrosIndex + 1];
}

// If no slug, redirect to main page
if (empty($slug)) {
    header('Location: ../centros-culturales');
    exit;
}

// Default meta values
$pageTitle = 'Centro Cultural - Calendario Cultural';
$pageDescription = 'Descubre este espacio cultural y sus eventos.';
$pageKeywords = 'centro cultural, eventos, cultura, arte';

// Load center data for meta tags
if ($slug) {
    try {
        $apiUrl = 'http://localhost/calendario-cultural/api/public/centros-culturales';
        $response = @file_get_contents($apiUrl);
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data && $data['success'] && $data['data']) {
                foreach ($data['data'] as $centro) {
                    if (($centro['meta_slug'] ?? $centro['slug'] ?? '') === $slug) {
                        $pageTitle = $centro['meta_titulo'] ?? ($centro['nombre'] . ' - Calendario Cultural');
                        $pageDescription = $centro['meta_descripcion'] ?? $centro['descripcion'] ?? $centro['nombre'];
                        $pageKeywords = $centro['meta_keywords'] ?? (($centro['tipo_centro_nombre'] ?? 'cultura') . ', centro cultural, ' . ($centro['ciudad_nombre'] ?? 'eventos'));
                        break;
                    }
                }
            }
        }
    } catch (Exception $e) {
        // Keep default values
    }
}

$currentPage = 'centros-culturales';
$additionalCSS = [
    '../assets/css/centros-culturales-fixes.css',
    '../assets/css/minimal-header.css'
];
$additionalJS = [
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
    '../assets/js/centro-detalle-clean.js'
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
                <h1 class="h3 mb-0">Centro Cultural</h1>
                <p class="text-muted mb-0">Información detallada del centro</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="../centros-culturales">Centros Culturales</a></li>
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

            <!-- Center Detail Container -->
            <div id="centroContainer" style="display: none;">
                <!-- Content loaded dynamically -->
            </div>

            <!-- Error State -->
            <div id="errorState" class="text-center py-5" style="display: none;">
                <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                <h4 class="mt-3">Centro cultural no encontrado</h4>
                <p class="text-muted">El centro que buscas no existe o ha sido eliminado.</p>
                <a href="../centros-culturales" class="btn btn-primary">Volver a centros culturales</a>
            </div>
        </div>

        <!-- Right Sidebar -->
        <aside class="col-lg-3">
            <!-- Map Widget -->
            <div class="widget">
                <div class="widget-title">
                    <h4>Ubicación</h4>
                </div>
                <div class="widget-content">
                    <div id="centerMap" style="height: 200px; border-radius: 8px;"></div>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
// Pass slug to JavaScript
window.centroSlug = '<?php echo htmlspecialchars($slug, ENT_QUOTES, 'UTF-8'); ?>';
</script>

<?php include '../includes/footer.php'; ?>