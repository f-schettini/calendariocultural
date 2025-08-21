<?php $title = 'Editar País'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar País</h1>
    <a href="<?= BASE_URL ?>paises" class="btn btn-secondary">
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
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($pais['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="codigo_iso" class="form-label">Código ISO</label>
                        <input type="text" class="form-control" id="codigo_iso" name="codigo_iso" maxlength="2" value="<?= htmlspecialchars($pais['codigo_iso']) ?>" placeholder="EC">
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar País
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>