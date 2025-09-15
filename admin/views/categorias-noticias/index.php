<?php $title = 'Categorías de Noticias'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Categorías de Noticias</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Categorías de Noticias
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=categorias-noticias&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nueva Categoría
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-bookmark me-2"></i>Lista de Categorías
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <div class="table-responsive">
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Descripción</th>
                        <th>Color</th>
                        <th>Vista Previa</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $categoria): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-gray-800"><?= htmlspecialchars($categoria['nombre']) ?></div>
                            <div class="text-muted fs-7">#<?= $categoria['id'] ?></div>
                        </td>
                        <td><?= htmlspecialchars($categoria['descripcion'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($categoria['color'] ?? '#007bff') ?></td>
                        <td>
                            <span class="badge" style="background-color: <?= htmlspecialchars($categoria['color'] ?? '#007bff') ?>">
                                <?= htmlspecialchars($categoria['nombre']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=categorias-noticias&action=edit&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-light btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=categorias-noticias&action=delete&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar esta categoría?')">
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