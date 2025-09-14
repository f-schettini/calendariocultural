<?php $title = 'Países'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Países</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Países
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=paises&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo País
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-globe me-2"></i>Lista de Países
            <span class="badge badge-secondary ms-2"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle">
                <thead>
                    <tr>
                        <th>País</th>
                        <th>Continente</th>
                        <th>Moneda</th>
                        <th>Idioma</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $pais): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-3">
                                    <div class="symbol-label bg-light-primary">
                                        <i class="bi bi-flag text-primary fs-2"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800"><?= htmlspecialchars($pais['nombre']) ?></div>
                                    <div class="text-muted fs-7">#<?= $pais['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($pais['continente'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($pais['moneda'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($pais['idioma'] ?? '-') ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=paises&action=edit&id=<?= $pais['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=paises&action=delete&id=<?= $pais['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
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