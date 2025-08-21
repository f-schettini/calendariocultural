<?php $title = 'Crear Evento'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Crear Evento</h1>
    <a href="<?= BASE_URL ?>eventos" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resumen" class="form-label">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="5"></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="fecha_inicio" class="form-label">Fecha Inicio *</label>
                        <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fecha_fin" class="form-label">Fecha Fin</label>
                        <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin">
                    </div>
                    
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="capacidad_maxima" class="form-label">Capacidad Máxima</label>
                        <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima">
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría *</label>
                        <select class="form-select" id="categoria_id" name="categoria_id" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>"><?= htmlspecialchars($categoria['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País *</label>
                        <select class="form-select" id="pais_id" name="pais_id" required>
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>"><?= htmlspecialchars($pais['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ciudad_id" class="form-label">Ciudad *</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id" required disabled>
                            <option value="">Seleccionar país primero...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="organizador_id" class="form-label">Organizador</label>
                        <select class="form-select" id="organizador_id" name="organizador_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->organizadores as $organizador): ?>
                                <option value="<?= $organizador['id'] ?>"><?= htmlspecialchars($organizador['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="centro_cultural_id" class="form-label">Centro Cultural</label>
                        <select class="form-select" id="centro_cultural_id" name="centro_cultural_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->centros_culturales as $centro): ?>
                                <option value="<?= $centro['id'] ?>"><?= htmlspecialchars($centro['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="destacado" name="destacado">
                        <label class="form-check-label" for="destacado">Evento Destacado</label>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar Evento
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>