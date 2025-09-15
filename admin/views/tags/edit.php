<?php $title = 'Editar Tag'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Tag</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=tags">Tags</a> / Editar
            </div>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger kt-animate">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Información del Tag</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="nombre" class="form-label fw-semibold">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($item['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="color" class="form-label fw-semibold">Color</label>
                        <input type="color" class="form-control form-control-color" id="color" name="color" 
                               value="<?= htmlspecialchars($item['color'] ?? '#6c757d') ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Vista Previa</label>
                        <div>
                            <span class="badge" id="preview" style="background-color: <?= htmlspecialchars($item['color'] ?? '#6c757d') ?>">
                                <?= htmlspecialchars($item['nombre'] ?? 'Nombre del Tag') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=tags" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Tag
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const colorInput = document.getElementById('color');
    const preview = document.getElementById('preview');
    
    function updatePreview() {
        preview.textContent = nombreInput.value || 'Nombre del Tag';
        preview.style.backgroundColor = colorInput.value;
    }
    
    nombreInput.addEventListener('input', updatePreview);
    colorInput.addEventListener('input', updatePreview);
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>