<?php $title = 'Editar Categoría de Noticia'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Categoría de Noticia</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=categorias-noticias">Categorías</a> / Editar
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
                    <h3 class="kt-card-title">Información de la Categoría</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="nombre" class="form-label fw-semibold">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($item['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($item['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="color" class="form-label fw-semibold">Color</label>
                        <input type="color" class="form-control form-control-color" id="color" name="color" 
                               value="<?= htmlspecialchars($item['color'] ?? '#007bff') ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Vista Previa</label>
                        <div>
                            <span class="badge" id="preview" style="background-color: <?= htmlspecialchars($item['color'] ?? '#007bff') ?>">
                                <?= htmlspecialchars($item['nombre'] ?? 'Nombre de la Categoría') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=categorias-noticias" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Categoría
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const colorInput = document.getElementById('color');
    const preview = document.getElementById('preview');
    
    function updatePreview() {
        preview.textContent = nombreInput.value || 'Nombre de la Categoría';
        preview.style.backgroundColor = colorInput.value;
    }
    
    nombreInput.addEventListener('input', updatePreview);
    colorInput.addEventListener('input', updatePreview);
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>