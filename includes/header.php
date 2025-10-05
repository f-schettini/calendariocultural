<?php
$pageTitle = $pageTitle ?? 'Calendario Cultural';
$pageDescription = $pageDescription ?? 'Plataforma líder en la promoción y difusión de eventos culturales';
$pageKeywords = $pageKeywords ?? 'eventos culturales, centros culturales, arte, cultura';
$currentPage = $currentPage ?? '';

// Configure base path for development and production
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$isProduction = !in_array($host, ['localhost', '127.0.0.1']);

if ($isProduction) {
    $basePath = $protocol . '://' . $host . '/';
} else {
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    $basePath = $protocol . '://' . $host . rtrim($scriptPath, '/') . '/';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords); ?>">
    
    <!-- Favicons -->
    <link rel="shortcut icon" href="<?php echo $basePath; ?>imgs/favicon.ico" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo $basePath; ?>admin/assets/css/calendariocultural-style.css" rel="stylesheet">
    <link href="<?php echo $basePath; ?>assets/css/city-theme-enhanced.css" rel="stylesheet">
    <link href="<?php echo $basePath; ?>assets/css/responsive-menu.css" rel="stylesheet">
    <link href="<?php echo $basePath; ?>assets/css/footer-city-style.css" rel="stylesheet">
    <link href="<?php echo $basePath; ?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo $basePath; ?>assets/css/city-header.css" rel="stylesheet">
    
    <?php if (isset($currentPage) && $currentPage === 'centros-culturales'): ?>
    <link href="<?php echo $basePath; ?>assets/css/centros-culturales-fixes.css" rel="stylesheet">
    <?php endif; ?>
    <?php if (isset($currentPage) && $currentPage === 'nosotros'): ?>
    <link href="<?php echo $basePath; ?>assets/css/nosotros-page.css" rel="stylesheet">
    <?php endif; ?>
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <?php if (strpos($css, 'http') === 0): ?>
                <link href="<?php echo $css; ?>" rel="stylesheet">
            <?php else: ?>
                <link href="<?php echo $basePath . $css; ?>" rel="stylesheet">
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <script src="<?php echo $basePath; ?>debug.js?v=<?php echo time(); ?>"></script>
</head>
<body>
    <div id="preloader">
        <div class="sk-spinner sk-spinner-wave">
            <div class="sk-rect1"></div>
            <div class="sk-rect2"></div>
            <div class="sk-rect3"></div>
            <div class="sk-rect4"></div>
            <div class="sk-rect5"></div>
        </div>
    </div>

    <div class="layer"></div>

    <!-- Header Plain with Shadow -->
    <header id="plain" class="shadow">      
        
        <div class="container">
            <div class="row">
                <div class="col-6">
                    <div id="logo_home">
                        <a href="<?php echo rtrim($basePath, '/'); ?>/" title="Calendario Cultural"><img src="<?php echo rtrim($basePath, '/'); ?>/imgs/logo-260.png" width="160" height="34" alt="Calendario Cultural" id="logo"></a>
                    </div>
                </div>
                <nav class="col-6">
                    <a class="cmn-toggle-switch cmn-toggle-switch__htx open_close" href="javascript:void(0);"><span>Menu mobile</span></a>
                    <div class="main-menu">
                        <div id="header_menu">
                            <img src="<?php echo rtrim($basePath, '/'); ?>/imgs/logo-260.png" width="160" height="34" alt="Calendario Cultural">
                        </div>
                        <a href="#" class="open_close" id="close_in"><i class="bi bi-x"></i></a>
                        <ul>
                            <li><a href="<?php echo rtrim($basePath, '/'); ?>/centros-culturales" class="<?php echo ($currentPage === 'centros-culturales') ? 'active' : ''; ?>">Centros Culturales</a></li>
                            <li><a href="<?php echo rtrim($basePath, '/'); ?>/noticias" class="<?php echo ($currentPage === 'noticias') ? 'active' : ''; ?>">Noticias</a></li>                            
                            <li><a href="<?php echo rtrim($basePath, '/'); ?>/nosotros" class="<?php echo ($currentPage === 'nosotros') ? 'active' : ''; ?>">Nosotros</a></li>
                            <li><a href="<?php echo rtrim($basePath, '/'); ?>/publicidad" class="<?php echo ($currentPage === 'publicidad') ? 'active' : ''; ?>">Publicidad</a></li>
                            <li><a href="<?php echo rtrim($basePath, '/'); ?>/contacto" class="<?php echo ($currentPage === 'contacto') ? 'active' : ''; ?>">Contacto</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>