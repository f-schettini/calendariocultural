<?php $title = 'Ciudades'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Ciudades</h1>
    <a href="<?= BASE_URL ?>?page=ciudades&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Ciudad
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar ciudades...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Provincia</th>
                        <th>País</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ciudades as $ciudad): ?>
                    <tr>
                        <td><?= $ciudad['id'] ?></td>
                        <td><?= htmlspecialchars($ciudad['nombre']) ?></td>
                        <td><?= htmlspecialchars($ciudad['provincia_nombre']) ?></td>
                        <td><?= htmlspecialchars($ciudad['pais_nombre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($ciudad['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=ciudades&action=edit&id=<?= $ciudad['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=ciudades&action=delete&id=<?= $ciudad['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar esta ciudad?')">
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