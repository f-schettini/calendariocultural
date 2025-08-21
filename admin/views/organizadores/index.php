<?php $title = 'Organizadores'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Organizadores</h1>
    <a href="<?= BASE_URL ?>?page=organizadores&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nuevo Organizador
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar organizadores...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($organizadores as $organizador): ?>
                    <tr>
                        <td><?= $organizador['id'] ?></td>
                        <td><?= htmlspecialchars($organizador['nombre']) ?></td>
                        <td><?= htmlspecialchars($organizador['email']) ?></td>
                        <td><?= htmlspecialchars($organizador['telefono']) ?></td>
                        <td><?= htmlspecialchars($organizador['ciudad_nombre']) ?></td>
                        <td><?= htmlspecialchars($organizador['pais_nombre']) ?></td>
                        <td>
                            <span class="badge <?= $organizador['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $organizador['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=organizadores&action=edit&id=<?= $organizador['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=organizadores&action=delete&id=<?= $organizador['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este organizador?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>searchTable('searchInput', 'dataTable');</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>