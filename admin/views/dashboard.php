<?php $title = 'Dashboard'; include __DIR__ . '/layout/header.php'; ?>

<h1>Dashboard</h1>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Eventos</h5>
                <p class="card-text display-4">
                    <?php
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->query("SELECT COUNT(*) FROM eventos");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Noticias</h5>
                <p class="card-text display-4">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM noticias");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Centros Culturales</h5>
                <p class="card-text display-4">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM centros_culturales");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Organizadores</h5>
                <p class="card-text display-4">
                    <?php
                    $stmt = $db->query("SELECT COUNT(*) FROM organizadores");
                    echo $stmt->fetchColumn();
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Eventos Recientes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Fecha</th>
                                <th>Ciudad</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $db->query("SELECT e.titulo, e.fecha_inicio, c.nombre as ciudad, e.estado 
                                              FROM eventos e 
                                              LEFT JOIN ciudades c ON e.ciudad_id = c.id 
                                              ORDER BY e.fecha_creacion DESC LIMIT 5");
                            while ($evento = $stmt->fetch()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($evento['titulo']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($evento['fecha_inicio'])) ?></td>
                                <td><?= htmlspecialchars($evento['ciudad']) ?></td>
                                <td>
                                    <span class="badge <?= $evento['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $evento['estado'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>