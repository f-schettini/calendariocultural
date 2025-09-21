<?php
$pageTitle = 'Contacto - Calendario Cultural';
$pageDescription = 'Contáctanos para más información sobre eventos culturales, centros culturales o publicidad.';
$pageKeywords = 'contacto, información, soporte, eventos culturales, consultas';
$currentPage = 'contacto';

include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header bg-light py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Contacto</h1>
                <p class="text-muted mb-0">Estamos aquí para ayudarte</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end">
                        <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>">Inicio</a></li>
                        <li class="breadcrumb-item active">Contacto</li>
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
                    <h2>Contáctanos</h2>
                    <p class="lead">Estamos aquí para ayudarte con cualquier consulta sobre eventos culturales.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="box_style_2 h-100 text-center">
                        <i class="bi bi-envelope"></i>
                        <h4>Email</h4>
                        <p><a href="mailto:info@calendariocultura.com">info@calendariocultura.com</a></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box_style_2 h-100 text-center">
                        <i class="bi bi-telephone"></i>
                        <h4>Teléfono</h4>
                        <p><a href="tel:+593999999999">+593 99 999 9999</a></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="box_style_2 h-100 text-center">
                        <i class="bi bi-clock"></i>
                        <h4>Horario</h4>
                        <p>Lunes a Viernes<br>9:00am - 6:00pm</p>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="col-12">
                            <label for="asunto" class="form-label">Asunto</label>
                            <input type="text" class="form-control" id="asunto" required>
                        </div>
                        <div class="col-12">
                            <label for="mensaje" class="form-label">Mensaje</label>
                            <textarea class="form-control" id="mensaje" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>