<?php include '../views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Editar Categoría de Noticia</h1>
    <a href="<?= BASE_URL ?>categorias-noticias" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($categoria['descripcion']) ?></textarea>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Color</label>
        <input type="color" name="color" class="form-control" value="<?= $categoria['color'] ?>">
    </div>
    
    <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
</form>

<?php include '../views/layout/footer.php'; ?>