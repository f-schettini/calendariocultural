<?php $title = 'Eventos'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Eventos (<?= count($eventos) ?> registros)</h1>
    <a href="<?= BASE_URL ?>?page=eventos&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo Evento
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Fecha Inicio</th>
                        <th>Ciudad</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Destacado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($eventos as $evento): ?>
                    <tr>
                        <td><?= $evento['id'] ?></td>
                        <td><?= htmlspecialchars($evento['titulo']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($evento['fecha_inicio'])) ?></td>
                        <td><?= htmlspecialchars($evento['ciudad_nombre']) ?></td>
                        <td><?= htmlspecialchars($evento['categoria_nombre']) ?></td>
                        <td>
                            <span class="badge <?= $evento['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $evento['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($evento['destacado']): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=eventos&action=edit&id=<?= $evento['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=eventos&action=delete&id=<?= $evento['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este evento?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        

    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>