<?php
$pageTitle = 'Nosotros - Calendario Cultural';
$pageDescription = 'Conoce más sobre nuestra misión y visión cultural. Conectamos a las personas con la riqueza cultural de su región.';
$pageKeywords = 'nosotros, misión, visión, equipo, cultura, arte, eventos culturales';
$currentPage = 'nosotros';

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Nosotros</h1>
                <p class="text-muted mb-0">Conoce más sobre nuestra misión y visión cultural</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>">Inicio</a></li>
                        <li class="breadcrumb-item active">Nosotros</li>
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
                    <h2>Nuestra Misión</h2>
                    <p class="lead">Conectar a las personas con la riqueza cultural de su región, promoviendo el acceso a eventos, centros culturales y experiencias que enriquezcan la vida de nuestra comunidad.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="box_style_2 h-100">
                        <i class="bi bi-eye"></i>
                        <h4>Nuestra <span>Visión</span></h4>
                        <p>Ser la plataforma líder en la promoción y difusión de eventos culturales, facilitando el descubrimiento de experiencias únicas y fomentando la participación activa en la vida cultural de cada comunidad.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="box_style_2 h-100" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                        <i class="bi bi-heart"></i>
                        <h4>Nuestros <span>Valores</span></h4>
                        <p>Inclusión cultural, accesibilidad, diversidad, calidad en la información, compromiso con la comunidad y pasión por el arte y la cultura en todas sus manifestaciones.</p>
                    </div>
                </div>
            </div>

            <div class="strip_all_tour_list mt-5">
                <div class="tour_list_desc">
                    <h3>¿Quiénes Somos?</h3>
                    <p>Somos un equipo apasionado por la cultura y el arte, dedicado a crear puentes entre los organizadores de eventos culturales y las personas que buscan experiencias enriquecedoras.</p>
                    
                    <p>Nuestro equipo está compuesto por profesionales de diversas áreas: tecnología, marketing cultural, gestión de eventos, y comunicación, todos unidos por el objetivo común de hacer la cultura más accesible para todos.</p>

                    <h4 class="mt-4">Lo que Ofrecemos:</h4>
                    <ul class="add_info justify-content-start">
                        <li>
                            <div class="tooltip_styled tooltip-effect-4">
                                <span class="tooltip-item"><i class="bi bi-calendar-event"></i></span>
                                <div class="tooltip-content">
                                    <h4>Eventos</h4>
                                    Información completa sobre eventos culturales de tu región
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="tooltip_styled tooltip-effect-4">
                                <span class="tooltip-item"><i class="bi bi-building"></i></span>
                                <div class="tooltip-content">
                                    <h4>Centros Culturales</h4>
                                    Directorio completo de espacios culturales
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="tooltip_styled tooltip-effect-4">
                                <span class="tooltip-item"><i class="bi bi-search"></i></span>
                                <div class="tooltip-content">
                                    <h4>Búsqueda Avanzada</h4>
                                    Filtros inteligentes para encontrar exactamente lo que buscas
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="tooltip_styled tooltip-effect-4">
                                <span class="tooltip-item"><i class="bi bi-geo-alt"></i></span>
                                <div class="tooltip-content">
                                    <h4>Cobertura Regional</h4>
                                    Eventos y centros culturales en múltiples países y ciudades
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>