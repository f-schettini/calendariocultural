<?php include '../views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Crear Recurrencia de Evento</h1>
    <a href="<?= BASE_URL ?>eventos-recurrencia" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<form method="POST">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Evento</label>
                <select name="evento_id" class="form-select" required>
                    <option value="">Seleccionar evento</option>
                    <?php foreach ($eventos as $evento): ?>
                    <option value="<?= $evento['id'] ?>"><?= htmlspecialchars($evento['titulo']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Tipo de Recurrencia</label>
                <select name="tipo_recurrencia" class="form-select" required>
                    <option value="diaria">Diaria</option>
                    <option value="semanal">Semanal</option>
                    <option value="mensual">Mensual</option>
                    <option value="anual">Anual</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Días de la Semana (JSON)</label>
                <input type="text" name="dias_semana" class="form-control" placeholder='["lunes","miércoles"]'>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Día del Mes</label>
                <input type="number" name="dia_mes" class="form-control" min="1" max="31">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Fecha Fin Recurrencia</label>
                <input type="date" name="fecha_fin_recurrencia" class="form-control">
            </div>
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Horario Específico (JSON)</label>
        <textarea name="horario_especifico" class="form-control" rows="3" placeholder='{"inicio":"09:00","fin":"17:00"}'></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Crear Recurrencia</button>
</form>

<?php include '../views/layout/footer.php'; ?>