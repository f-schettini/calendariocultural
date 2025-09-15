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
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th>Ciudad</th>
                        <th>Provincia</th>
                        <th>Fecha Creación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php 
                    $currentCountry = '';
                    $currentProvince = '';
                    foreach ($items as $ciudad): 
                        $countryProvince = ($ciudad['pais_nombre'] ?: 'Sin País') . ' > ' . ($ciudad['provincia_nombre'] ?: 'Sin Provincia');
                        if ($currentCountry !== $ciudad['pais_nombre']):
                            $currentCountry = $ciudad['pais_nombre'];
                            $currentProvince = '';
                    ?>
                    <tr class="table-primary">
                        <td colspan="4">
                            <div class="fw-bold text-primary d-flex align-items-center">
                                <i class="bi bi-flag me-2"></i>
                                <span><?= htmlspecialchars($currentCountry ?: 'Sin País') ?></span>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($currentProvince !== $ciudad['provincia_nombre']): 
                        $currentProvince = $ciudad['provincia_nombre'];
                    ?>
                    <tr class="table-secondary">
                        <td colspan="4">
                            <div class="fw-semibold text-secondary d-flex align-items-center ms-3">
                                <i class="bi bi-arrow-return-right me-2"></i>
                                <i class="bi bi-map me-2"></i>
                                <span><?= htmlspecialchars($currentProvince ?: 'Sin Provincia') ?></span>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>
                            <div class="ms-5 d-flex align-items-center">
                                <i class="bi bi-arrow-return-right text-muted me-2"></i>
                                <i class="bi bi-geo-alt text-info me-2"></i>
                                <div>
                                    <div class="fw-bold text-gray-800"><?= htmlspecialchars($ciudad['nombre']) ?></div>
                                    <div class="text-muted fs-7">#<?= $ciudad['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($ciudad['provincia_nombre'] ?? '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($ciudad['fecha_creacion'])) ?></td>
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

<script src="<?= BASE_URL ?>assets/js/table-search.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    initTableSearch('dataTable');
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>