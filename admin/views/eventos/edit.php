<?php $title = 'Editar Evento'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Evento</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=eventos">Eventos</a> / Editar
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
                    <h3 class="kt-card-title">Información del Evento</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="titulo" class="form-label fw-semibold">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               value="<?= htmlspecialchars($evento['titulo'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Descripción *</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="6" required><?= htmlspecialchars($evento['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="fecha_inicio" class="form-label fw-semibold">Fecha y Hora Inicio *</label>
                                <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                                       value="<?= date('Y-m-d\TH:i', strtotime($evento['fecha_inicio'] ?? '')) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="fecha_fin" class="form-label fw-semibold">Fecha y Hora Fin</label>
                                <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin" 
                                       value="<?= $evento['fecha_fin'] ? date('Y-m-d\TH:i', strtotime($evento['fecha_fin'])) : '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="direccion" class="form-label fw-semibold">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" 
                               value="<?= htmlspecialchars($evento['direccion'] ?? '') ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="precio" class="form-label fw-semibold">Precio</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio" name="precio" 
                                           step="0.01" min="0" value="<?= $evento['precio'] ?? '' ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="capacidad_maxima" class="form-label fw-semibold">Capacidad Máxima</label>
                                <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima" 
                                       min="1" value="<?= $evento['capacidad_maxima'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="imagen" class="form-label fw-semibold">Imagen del Evento</label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                                <?php if (!empty($evento['imagen_url'])): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">Imagen actual:</small><br>
                                        <img src="<?= BASE_URL . '../' . $evento['imagen_url'] ?>" alt="Imagen actual" class="img-thumbnail" style="max-width: 100px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Información Adicional</h3>
                </div>
                <div class="kt-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="contacto_email" class="form-label fw-semibold">Email de Contacto</label>
                                <input type="email" class="form-control" id="contacto_email" name="contacto_email" 
                                       value="<?= htmlspecialchars($evento['contacto_email'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="contacto_telefono" class="form-label fw-semibold">Teléfono de Contacto</label>
                                <input type="tel" class="form-control" id="contacto_telefono" name="contacto_telefono" 
                                       value="<?= htmlspecialchars($evento['contacto_telefono'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="url_externa" class="form-label fw-semibold">URL Externa</label>
                        <input type="url" class="form-control" id="url_externa" name="url_externa" 
                               value="<?= htmlspecialchars($evento['url_externa'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-4">
                        <label for="tags" class="form-label fw-semibold">Tags (separados por comas)</label>
                        <input type="text" class="form-control" id="tags" name="tags" 
                               value="<?= htmlspecialchars($evento['tags'] ?? '') ?>" 
                               placeholder="música, arte, cultura">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Clasificación</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="categoria_evento_id" class="form-label fw-semibold">Categoría *</label>
                        <select class="form-select" id="categoria_evento_id" name="categoria_evento_id" required>
                            <option value="">Seleccionar categoría...</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" 
                                        <?= ($evento['categoria_evento_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="ciudad_id" class="form-label fw-semibold">Ciudad *</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id" required>
                            <option value="">Seleccionar ciudad...</option>
                            <?php foreach ($ciudades as $ciudad): ?>
                                <option value="<?= $ciudad['id'] ?>" 
                                        <?= ($evento['ciudad_id'] ?? '') == $ciudad['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ciudad['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="organizador_id" class="form-label fw-semibold">Organizador</label>
                        <select class="form-select" id="organizador_id" name="organizador_id">
                            <option value="">Seleccionar organizador...</option>
                            <?php foreach ($organizadores as $organizador): ?>
                                <option value="<?= $organizador['id'] ?>" 
                                        <?= ($evento['organizador_id'] ?? '') == $organizador['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($organizador['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="centro_cultural_id" class="form-label fw-semibold">Centro Cultural</label>
                        <select class="form-select" id="centro_cultural_id" name="centro_cultural_id">
                            <option value="">Seleccionar centro...</option>
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?= $centro['id'] ?>" 
                                        <?= ($evento['centro_cultural_id'] ?? '') == $centro['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($centro['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Configuración</h3>
                </div>
                <div class="kt-card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="estado" name="estado" 
                               <?= ($evento['estado'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="estado">
                            Evento Activo
                        </label>
                    </div>
                    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="destacado" name="destacado" 
                               <?= ($evento['destacado'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="destacado">
                            Evento Destacado
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=eventos" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Evento
        </button>
    </div>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>