<?php $title = 'Crear Categoría'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Crear Categoría de Evento</h1>
    <a href="<?= BASE_URL ?>categorias-eventos" class="btn btn-secondary">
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
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria_padre_id" class="form-label">Categoría Padre</label>
                        <select class="form-select" id="categoria_padre_id" name="categoria_padre_id">
                            <option value="">Sin categoría padre</option>
                            <?php foreach ($this->categorias_padre as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>"><?= htmlspecialchars($categoria['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="color" name="color" value="#007bff">
                    </div>
                    
                    <div class="mb-3">
                        <label for="icono" class="form-label">Icono Bootstrap</label>
                        <input type="text" class="form-control" id="icono" name="icono" placeholder="calendar-event">
                        <small class="form-text text-muted">Nombre del icono sin 'bi-'</small>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar Categoría
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>