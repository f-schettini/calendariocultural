<?php $title = 'Centros Culturales'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Centros Culturales</h1>
    <a href="<?= BASE_URL ?>?page=centros&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo Centro
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar centros...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Estado</th>
                        <th>Destacado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($centros as $centro): ?>
                    <tr>
                        <td><?= $centro['id'] ?></td>
                        <td><?= htmlspecialchars($centro['nombre']) ?></td>
                        <td><?= htmlspecialchars($centro['tipo_centro_nombre']) ?></td>
                        <td><?= htmlspecialchars($centro['ciudad_nombre']) ?></td>
                        <td><?= htmlspecialchars($centro['pais_nombre']) ?></td>
                        <td>
                            <span class="badge <?= $centro['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $centro['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($centro['destacado']): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=centros&action=edit&id=<?= $centro['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=centros&action=delete&id=<?= $centro['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este centro?')">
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