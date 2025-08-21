<?php $title = 'Editar Rol'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Rol</h1>
    <a href="<?= BASE_URL ?>roles" class="btn btn-secondary">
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
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($rol['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($rol['descripcion']) ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Permisos</label>
                        <?php $permisos_actuales = json_decode($rol['permisos'], true) ?? []; ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permisos[]" value="create" id="create" <?= in_array('create', $permisos_actuales) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="create">Crear</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permisos[]" value="read" id="read" <?= in_array('read', $permisos_actuales) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="read">Leer</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permisos[]" value="update" id="update" <?= in_array('update', $permisos_actuales) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="update">Actualizar</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permisos[]" value="delete" id="delete" <?= in_array('delete', $permisos_actuales) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="delete">Eliminar</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permisos[]" value="manage_users" id="manage_users" <?= in_array('manage_users', $permisos_actuales) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="manage_users">Gestionar Usuarios</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Rol
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>