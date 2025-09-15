<?php $title = 'Provincias'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Provincias</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Configuración / Ubicación / Provincias
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=provincias&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nueva Provincia
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-map me-2"></i>Lista de Provincias
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items ?? []) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th>Provincia</th>
                        <th>País</th>
                        <th>Fecha Creación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php 
                    $currentCountry = '';
                    foreach ($items ?? [] as $provincia): 
                        if ($currentCountry !== $provincia['pais_nombre']):
                            $currentCountry = $provincia['pais_nombre'];
                    ?>
                    <tr class="table-secondary">
                        <td colspan="4">
                            <div class="fw-bold text-primary d-flex align-items-center">
                                <i class="bi bi-flag me-2"></i>
                                <span><?= htmlspecialchars($currentCountry ?: 'Sin País') ?></span>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>
                            <div class="ms-4 d-flex align-items-center">
                                <i class="bi bi-arrow-return-right text-muted me-2"></i>
                                <div>
                                    <div class="fw-bold text-gray-800"><?= htmlspecialchars($provincia['nombre']) ?></div>
                                    <div class="text-muted fs-7">#<?= $provincia['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($provincia['pais_nombre'] ?? '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($provincia['fecha_creacion'])) ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=provincias&action=edit&id=<?= $provincia['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=provincias&action=delete&id=<?= $provincia['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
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

<script src="<?= BASE_URL ?>assets/js/table-search.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    initTableSearch('dataTable');
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>