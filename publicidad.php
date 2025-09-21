<?php
$pageTitle = 'Publicidad - Calendario Cultural';
$pageDescription = 'Promociona tus eventos culturales con nosotros. Llega a miles de personas interesadas en cultura y arte.';
$pageKeywords = 'publicidad, promoción, eventos culturales, marketing cultural, anuncios';
$currentPage = 'publicidad';

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Publicidad</h1>
                <p class="text-muted mb-0">Promociona tus eventos culturales con nosotros</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>">Inicio</a></li>
                        <li class="breadcrumb-item active">Publicidad</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container margin_60">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="strip_all_tour_list">
                <div class="tour_list_desc text-center">
                    <h2>Promociona tu Evento</h2>
                    <p class="lead">Llega a miles de personas interesadas en cultura y arte.</p>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="box_style_2 h-100">
                        <i class="bi bi-megaphone"></i>
                        <h4>Promoción <span>Básica</span></h4>
                        <p>Listado en nuestra plataforma con información básica del evento.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box_style_2 h-100" style="background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);">
                        <i class="bi bi-star"></i>
                        <h4>Promoción <span>Premium</span></h4>
                        <p>Evento destacado con mayor visibilidad y posicionamiento preferencial.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box_style_2 h-100" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                        <i class="bi bi-lightning"></i>
                        <h4>Promoción <span>VIP</span></h4>
                        <p>Máxima visibilidad con banners, redes sociales y newsletter.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>