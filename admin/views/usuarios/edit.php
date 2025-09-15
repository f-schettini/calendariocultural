<?php $title = 'Editar Usuario'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Usuario</h1>
    <a href="<?= BASE_URL ?>?page=usuarios" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario *</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" value="<?= htmlspecialchars($item['usuario'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="clave" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="clave" name="clave" placeholder="Dejar vacío para mantener actual">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="usuarios_roles_id" class="form-label">Rol *</label>
                        <select class="form-select" id="usuarios_roles_id" name="usuarios_roles_id" required>
                            <option value="">Seleccionar...</option>
                            <?php if (isset($roles)): ?>
                                <?php foreach ($roles as $rol): ?>
                                    <option value="<?= $rol['id'] ?>" <?= ($item['usuarios_roles_id'] ?? '') == $rol['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($rol['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="estado" name="estado" <?= ($item['estado'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="estado">Usuario Activo</label>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>