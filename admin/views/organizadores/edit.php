<?php $title = 'Editar Organizador'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Organizador</h1>
    <a href="<?= BASE_URL ?>organizadores" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($item['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars($item['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contacto" class="form-label">Contacto</label>
                        <input type="text" class="form-control" id="contacto" name="contacto" value="<?= htmlspecialchars($item['contacto'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($item['telefono'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sitio_web" class="form-label">Sitio Web</label>
                        <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="<?= htmlspecialchars($item['sitio_web'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" <?= ($item['pais_id'] ?? '') == $pais['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pais['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="provincia_id" class="form-label">Provincia</label>
                        <select class="form-select" id="provincia_id" name="provincia_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->provincias as $provincia): ?>
                                <option value="<?= $provincia['id'] ?>" <?= ($item['provincia_id'] ?? '') == $provincia['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($provincia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ciudad_id" class="form-label">Ciudad</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->ciudades as $ciudad): ?>
                                <option value="<?= $ciudad['id'] ?>" <?= ($item['ciudad_id'] ?? '') == $ciudad['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ciudad['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label>
                        <select class="form-select" id="imagen" name="imagen">
                            <option value="">Sin imagen...</option>
                            <?php 
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->query("SELECT * FROM imagenes WHERE tipo_entidad = 'organizador' ORDER BY nombre_archivo");
                            $imagenes = $stmt->fetchAll();
                            foreach ($imagenes as $img): ?>
                                <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>" <?= ($item['imagen'] ?? '') == $img['ruta_archivo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($img['nombre_archivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Seleccione una imagen de organizadores subida previamente</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="estado" name="estado" <?= ($item['estado'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="estado">
                                Activo
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Organizador
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>