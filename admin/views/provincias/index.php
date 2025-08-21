<?php $title = 'Provincias'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Provincias</h1>
    <a href="<?= BASE_URL ?>?page=provincias&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Provincia
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar provincias...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($provincias as $provincia): ?>
                    <tr>
                        <td><?= $provincia['id'] ?></td>
                        <td><?= htmlspecialchars($provincia['nombre']) ?></td>
                        <td><?= htmlspecialchars($provincia['pais_nombre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($provincia['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=provincias&action=edit&id=<?= $provincia['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=provincias&action=delete&id=<?= $provincia['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar esta provincia?')">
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