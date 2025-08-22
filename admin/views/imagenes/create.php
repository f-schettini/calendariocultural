<?php include '../views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Crear Imagen</h1>
    <a href="<?= BASE_URL ?>imagenes" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<form method="POST">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nombre del Archivo</label>
                <input type="text" name="nombre_archivo" class="form-control" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Ruta del Archivo</label>
                <input type="text" name="ruta_archivo" class="form-control" required>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Tipo de Entidad</label>
                <select name="tipo_entidad" class="form-select" required>
                    <option value="evento">Evento</option>
                    <option value="organizador">Organizador</option>
                    <option value="centro_cultural">Centro Cultural</option>
                    <option value="noticia">Noticia</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">ID de la Entidad</label>
                <input type="number" name="entidad_id" class="form-control" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Orden</label>
                <input type="number" name="orden" class="form-control" value="0">
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Texto Alternativo</label>
                <input type="text" name="alt_text" class="form-control">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3 form-check">
                <input type="checkbox" name="es_principal" class="form-check-input" id="es_principal">
                <label class="form-check-label" for="es_principal">Es imagen principal</label>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">Crear Imagen</button>
</form>

<?php include '../views/layout/footer.php'; ?>