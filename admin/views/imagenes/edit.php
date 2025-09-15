<?php $title = 'Editar Imagen'; include __DIR__ . '/../layout/header.php'; ?>

<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Imagen</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=imagenes">Imágenes</a> / Editar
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
                        <label class="form-label fw-semibold">Archivo Actual</label>
                        <div class="alert alert-info">
                            <strong>Nombre:</strong> <?= htmlspecialchars($item['nombre_archivo'] ?? 'Sin archivo') ?><br>
                            <strong>Ruta:</strong> <?= htmlspecialchars($item['ruta_archivo'] ?? 'Sin ruta') ?>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="tipo_entidad" class="form-label fw-semibold">Tipo de Entidad *</label>
                        <select class="form-select" id="tipo_entidad" name="tipo_entidad" required>
                            <option value="evento" <?= ($item['tipo_entidad'] ?? '') == 'evento' ? 'selected' : '' ?>>Evento</option>
                            <option value="organizador" <?= ($item['tipo_entidad'] ?? '') == 'organizador' ? 'selected' : '' ?>>Organizador</option>
                            <option value="centro_cultural" <?= ($item['tipo_entidad'] ?? '') == 'centro_cultural' ? 'selected' : '' ?>>Centro Cultural</option>
                            <option value="noticia" <?= ($item['tipo_entidad'] ?? '') == 'noticia' ? 'selected' : '' ?>>Noticia</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="archivo" class="form-label fw-semibold">Cambiar Archivo</label>
                        <input type="file" class="form-control" id="archivo" name="archivo" accept="image/*">
                        <div class="form-text">Deje vacío para mantener el archivo actual</div>
                    </div>
                    

                    
                    <div class="mb-4">
                        <label for="alt_text" class="form-label fw-semibold">Texto Alternativo</label>
                        <input type="text" class="form-control" id="alt_text" name="alt_text" 
                               value="<?= htmlspecialchars($item['alt_text'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label for="orden" class="form-label fw-semibold">Orden</label>
                        <input type="number" class="form-control" id="orden" name="orden" 
                               value="<?= $item['orden'] ?? 0 ?>" min="0">
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="es_principal" name="es_principal" 
                                   <?= ($item['es_principal'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="es_principal">
                                Imagen Principal
                            </label>
                        </div>
                    </div>
                    
                    <?php if (!empty($item['ruta_archivo'])): ?>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Vista Previa</label>
                        <div class="symbol symbol-100px">
                            <img src="<?= UPLOADS_URL . htmlspecialchars($item['ruta_archivo']) ?>" alt="<?= htmlspecialchars($item['alt_text'] ?? $item['nombre_archivo']) ?>" class="w-100">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=imagenes" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Imagen
        </button>
    </div>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>