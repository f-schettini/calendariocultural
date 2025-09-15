<?php $title = 'Crear Imagen'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Crear Imagen</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=imagenes">Imágenes</a> / Crear
            </div>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger kt-animate">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Información de la Imagen</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="tipo_entidad" class="form-label fw-semibold">Tipo de Entidad *</label>
                        <select class="form-select" id="tipo_entidad" name="tipo_entidad" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="evento" <?= ($data['tipo_entidad'] ?? '') == 'evento' ? 'selected' : '' ?>>Evento</option>
                            <option value="organizador" <?= ($data['tipo_entidad'] ?? '') == 'organizador' ? 'selected' : '' ?>>Organizador</option>
                            <option value="centro_cultural" <?= ($data['tipo_entidad'] ?? '') == 'centro_cultural' ? 'selected' : '' ?>>Centro Cultural</option>
                            <option value="noticia" <?= ($data['tipo_entidad'] ?? '') == 'noticia' ? 'selected' : '' ?>>Noticia</option>
                        </select>
                        <div class="form-text">Determina la carpeta donde se guardará la imagen</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="archivo" class="form-label fw-semibold">Archivo de Imagen *</label>
                        <input type="file" class="form-control" id="archivo" name="archivo" accept="image/*" required>
                        <div class="form-text">El nombre y ruta se generarán automáticamente</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="alt_text" class="form-label fw-semibold">Texto Alternativo</label>
                        <input type="text" class="form-control" id="alt_text" name="alt_text" 
                               value="<?= htmlspecialchars($data['alt_text'] ?? '') ?>" 
                               placeholder="Se usará el nombre del archivo si se deja vacío">
                    </div>
                    
                    <div class="mb-4">
                        <label for="orden" class="form-label fw-semibold">Orden</label>
                        <input type="number" class="form-control" id="orden" name="orden" 
                               value="<?= $data['orden'] ?? 0 ?>" min="0">
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="es_principal" name="es_principal" 
                                   <?= ($data['es_principal'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="es_principal">
                                Imagen Principal
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=imagenes" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Crear Imagen
        </button>
    </div>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>