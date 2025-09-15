<?php $title = 'Imágenes'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Imágenes</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Imágenes
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=imagenes&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nueva Imagen
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-image me-2"></i>Lista de Imágenes
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Archivo</th>
                        <th>Tipo Entidad</th>
                        <th>Principal</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $imagen): ?>
                    <tr>
                        <td>
                            <div class="symbol symbol-50px">
                                <?php if (!empty($imagen['ruta_archivo'])): ?>
                                    <img src="<?= UPLOADS_URL . htmlspecialchars($imagen['ruta_archivo']) ?>" alt="<?= htmlspecialchars($imagen['alt_text'] ?? $imagen['nombre_archivo']) ?>" class="w-100">
                                <?php else: ?>
                                    <div class="symbol-label bg-light text-muted">
                                        <i class="bi bi-image fs-3"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-gray-800"><?= htmlspecialchars($imagen['nombre_archivo'] ?? 'Sin archivo') ?></div>
                            <div class="text-muted fs-7">#<?= $imagen['id'] ?? 0 ?></div>
                        </td>
                        <td><?= htmlspecialchars($imagen['tipo_entidad'] ?? '-') ?></td>
                        <td><?= ($imagen['es_principal'] ?? 0) ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=imagenes&action=edit&id=<?= $imagen['id'] ?>" 
                                   class="btn btn-light btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=imagenes&action=delete&id=<?= $imagen['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar esta imagen?')">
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