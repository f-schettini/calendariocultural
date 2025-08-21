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
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($organizador['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars($organizador['descripcion']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contacto" class="form-label">Contacto</label>
                        <input type="text" class="form-control" id="contacto" name="contacto" value="<?= htmlspecialchars($organizador['contacto']) ?>">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($organizador['telefono']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($organizador['email']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sitio_web" class="form-label">Sitio Web</label>
                        <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="<?= htmlspecialchars($organizador['sitio_web']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" <?= $organizador['pais_id'] == $pais['id'] ? 'selected' : '' ?>>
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
                                <option value="<?= $provincia['id'] ?>" <?= $organizador['provincia_id'] == $provincia['id'] ? 'selected' : '' ?>>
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
                                <option value="<?= $ciudad['id'] ?>" <?= $organizador['ciudad_id'] == $ciudad['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ciudad['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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