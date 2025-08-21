<?php $title = 'Categorías de Eventos'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Categorías de Eventos</h1>
    <a href="<?= BASE_URL ?>?page=categorias-eventos&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Categoría
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar categorías...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Color</th>
                        <th>Icono</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                    <tr>
                        <td><?= $categoria['id'] ?></td>
                        <td><?= htmlspecialchars($categoria['nombre']) ?></td>
                        <td>
                            <span class="badge" style="background-color: <?= $categoria['color'] ?>">
                                <?= $categoria['color'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($categoria['icono']): ?>
                                <i class="bi bi-<?= $categoria['icono'] ?>"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $categoria['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $categoria['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($categoria['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=categorias-eventos&action=edit&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=categorias-eventos&action=delete&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar esta categoría?')">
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

<script>searchTable('searchInput', 'dataTable');</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>