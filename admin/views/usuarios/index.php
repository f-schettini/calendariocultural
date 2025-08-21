<?php $title = 'Usuarios'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Usuarios</h1>
    <a href="<?= BASE_URL ?>?page=usuarios&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= $usuario['id'] ?></td>
                        <td><?= htmlspecialchars($usuario['usuario']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td><?= htmlspecialchars($usuario['rol_nombre']) ?></td>
                        <td>
                            <span class="badge <?= $usuario['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $usuario['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($usuario['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=usuarios&action=edit&id=<?= $usuario['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                <a href="<?= BASE_URL ?>?page=usuarios&action=delete&id=<?= $usuario['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este usuario?')">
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

<?php include __DIR__ . '/../layout/footer.php'; ?>