<?php $title = 'Noticias'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Noticias</h1>
    <a href="<?= BASE_URL ?>?page=noticias&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Noticia
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Buscar noticias...">
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Autor</th>
                        <th>Fecha Publicación</th>
                        <th>Estado</th>
                        <th>Destacado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($noticias as $noticia): ?>
                    <tr>
                        <td><?= $noticia['id'] ?></td>
                        <td><?= htmlspecialchars($noticia['titulo']) ?></td>
                        <td><?= htmlspecialchars($noticia['categoria_nombre']) ?></td>
                        <td><?= htmlspecialchars($noticia['autor_nombre']) ?></td>
                        <td><?= $noticia['fecha_publicacion'] ? date('d/m/Y', strtotime($noticia['fecha_publicacion'])) : '-' ?></td>
                        <td>
                            <span class="badge <?= $noticia['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $noticia['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($noticia['destacado']): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=noticias&action=edit&id=<?= $noticia['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=noticias&action=delete&id=<?= $noticia['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar esta noticia?')">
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