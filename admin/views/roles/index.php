<?php $title = 'Roles'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Roles de Usuario</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Roles
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=roles&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Rol
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-shield-check me-2"></i>Lista de Roles
            <span class="badge badge-secondary ms-2"><?= count($items ?? []) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle">
                <thead>
                    <tr>
                        <th>Rol</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items ?? [] as $rol): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-gray-800"><?= htmlspecialchars($rol['nombre']) ?></div>
                            <div class="text-muted fs-7">#<?= $rol['id'] ?></div>
                        </td>
                        <td><?= htmlspecialchars($rol['descripcion'] ?? '-') ?></td>
                        <td>
                            <span class="kt-badge <?= ($rol['estado'] ?? 1) ? 'kt-badge-success' : 'kt-badge-danger' ?>">
                                <?= ($rol['estado'] ?? 1) ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=roles&action=edit&id=<?= $rol['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=roles&action=delete&id=<?= $rol['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar este rol?')">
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