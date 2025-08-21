<?php $title = 'Editar Ciudad'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Ciudad</h1>
    <a href="<?= BASE_URL ?>ciudades" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($ciudad['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País *</label>
                        <select class="form-select" id="pais_id" name="pais_id" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" <?= $ciudad['pais_id'] == $pais['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pais['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="provincia_id" class="form-label">Provincia *</label>
                        <select class="form-select" id="provincia_id" name="provincia_id" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->provincias as $provincia): ?>
                                <option value="<?= $provincia['id'] ?>" <?= $ciudad['provincia_id'] == $provincia['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($provincia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Ciudad
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>