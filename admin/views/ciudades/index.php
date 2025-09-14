<?php $title = 'Ciudades'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Ciudades</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Ciudades
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=ciudades&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nueva Ciudad
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-building me-2"></i>Lista de Ciudades
            <span class="badge badge-secondary ms-2"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle">
                <thead>
                    <tr>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Código Postal</th>
                        <th>Coordenadas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $ciudad): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-3">
                                    <div class="symbol-label bg-light-info">
                                        <i class="bi bi-geo-alt text-info fs-2"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800"><?= htmlspecialchars($ciudad['nombre']) ?></div>
                                    <div class="text-muted fs-7">#<?= $ciudad['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-light"><?= htmlspecialchars($ciudad['pais_nombre'] ?? 'N/A') ?></span>
                        </td>
                        <td><?= htmlspecialchars($ciudad['codigo_postal'] ?? '') ?></td>
                        <td>
                            <?php if (($ciudad['latitud'] ?? null) && ($ciudad['longitud'] ?? null)): ?>
                                <small class="text-muted">
                                    <?= number_format($ciudad['latitud'], 4) ?>, <?= number_format($ciudad['longitud'], 4) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">No definidas</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=ciudades&action=edit&id=<?= $ciudad['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=ciudades&action=delete&id=<?= $ciudad['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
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

<?php include __DIR__ . '/../layout/footer.php'; ?>