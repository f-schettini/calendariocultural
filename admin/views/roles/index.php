<?php $title = 'Roles'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Roles de Usuario</h1>
    <a href="<?= BASE_URL ?>?page=roles&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo Rol
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar roles...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Permisos</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $rol): ?>
                    <tr>
                        <td><?= $rol['id'] ?></td>
                        <td><?= htmlspecialchars($rol['nombre']) ?></td>
                        <td><?= htmlspecialchars($rol['descripcion']) ?></td>
                        <td>
                            <?php 
                            $permisos = json_decode($rol['permisos'], true);
                            echo count($permisos) . ' permisos';
                            ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($rol['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=roles&action=edit&id=<?= $rol['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($rol['id'] != 1): ?>
                                <a href="<?= BASE_URL ?>?page=roles&action=delete&id=<?= $rol['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este rol?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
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