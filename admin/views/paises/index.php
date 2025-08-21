<?php $title = 'Países'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Países</h1>
    <a href="<?= BASE_URL ?>?page=paises&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo País
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código ISO</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paises as $pais): ?>
                    <tr>
                        <td><?= $pais['id'] ?></td>
                        <td><?= htmlspecialchars($pais['nombre']) ?></td>
                        <td><?= htmlspecialchars($pais['codigo_iso']) ?></td>
                        <td><?= date('d/m/Y', strtotime($pais['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=paises&action=edit&id=<?= $pais['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=paises&action=delete&id=<?= $pais['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este país?')">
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