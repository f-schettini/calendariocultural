<?php $title = 'Tipos de Centros'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Tipos de Centros</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Tipos de Centros
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=tipos-centros&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Tipo
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-building me-2"></i>Lista de Tipos de Centros
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $tipo): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-gray-800"><?= htmlspecialchars($tipo['nombre']) ?></div>
                            <div class="text-muted fs-7">#<?= $tipo['id'] ?></div>
                        </td>
                        <td><?= htmlspecialchars($tipo['descripcion'] ?? '-') ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=tipos-centros&action=edit&id=<?= $tipo['id'] ?>" 
                                   class="btn btn-light btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=tipos-centros&action=delete&id=<?= $tipo['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar este tipo de centro?')">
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