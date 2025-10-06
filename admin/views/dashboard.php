<?php $title = 'Dashboard'; include __DIR__ . '/layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Dashboard</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Dashboard
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>index.php?page=eventos&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Evento
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card">
            <div class="kt-card-body text-center">
                <i class="bi bi-calendar-event fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    require_once __DIR__ . '/../config/database.php';
                    $database = new Database();
                    $db = $database->getConnection();
                    $stmt = $db->query("SELECT COUNT(*) FROM eventos");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Eventos</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card success">
            <div class="kt-card-body text-center">
                <i class="bi bi-newspaper fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM noticias");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Noticias</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card info">
            <div class="kt-card-body text-center">
                <i class="bi bi-building fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM centros_culturales");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Centros</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card warning">
            <div class="kt-card-body text-center">
                <i class="bi bi-globe fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM paises");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Países</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card secondary">
            <div class="kt-card-body text-center">
                <i class="bi bi-map fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM provincias");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Provincias</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="kt-card kt-stats-card dark">
            <div class="kt-card-body text-center">
                <i class="bi bi-geo-alt fs-2x mb-3 d-block"></i>
                <div class="kt-stats-number">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM ciudades");
                    echo $stmt->fetchColumn();
                    ?>
                </div>
                <div class="kt-stats-label">Ciudades</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Events Table -->
<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-clock-history me-2"></i>Eventos Recientes
        </h3>
        <div class="kt-card-toolbar">
            <a href="<?= BASE_URL ?>index.php?page=eventos" class="btn btn-sm btn-light">
                Ver Todos
            </a>
        </div>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Fecha</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $db->query("SELECT e.id, e.titulo, e.fecha_inicio, c.nombre as ciudad, e.estado 
                                      FROM eventos e 
                                      LEFT JOIN ciudades c ON e.ciudad_id = c.id 
                                      ORDER BY e.fecha_creacion DESC LIMIT 8");
                    while ($evento = $stmt->fetch()):
                    ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($evento['titulo']) ?></div>
                        </td>
                        <td>
                            <span class="text-muted"><?= date('d/m/Y H:i', strtotime($evento['fecha_inicio'])) ?></span>
                        </td>
                        <td>
                            <span class="badge badge-light"><?= htmlspecialchars($evento['ciudad']) ?></span>
                        </td>
                        <td>
                            <span class="kt-badge <?= $evento['estado'] ? 'kt-badge-success' : 'kt-badge-danger' ?>">
                                <?= $evento['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?= BASE_URL ?>index.php?page=eventos&action=edit&id=<?= $evento['id'] ?>" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>