<?php include '../views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Tag</h1>
    <a href="<?= BASE_URL ?>tags" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nombre del Tag</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($tag['nombre']) ?>" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Actualizar Tag</button>
</form>

<?php include '../views/layout/footer.php'; ?>