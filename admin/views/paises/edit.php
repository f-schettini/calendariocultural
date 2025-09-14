<?php $title = 'Editar País'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar País</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=paises">Países</a> / Editar
            </div>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger kt-animate">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Información del País</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="nombre" class="form-label fw-semibold">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($item['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="codigo" class="form-label fw-semibold">Código ISO</label>
                                <input type="text" class="form-control" id="codigo" name="codigo" 
                                       value="<?= htmlspecialchars($item['codigo'] ?? '') ?>" 
                                       placeholder="EC, CO, PE" maxlength="3">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="continente" class="form-label fw-semibold">Continente</label>
                                <select class="form-select" id="continente" name="continente">
                                    <option value="">Seleccionar...</option>
                                    <option value="América" <?= ($item['continente'] ?? '') == 'América' ? 'selected' : '' ?>>América</option>
                                    <option value="Europa" <?= ($item['continente'] ?? '') == 'Europa' ? 'selected' : '' ?>>Europa</option>
                                    <option value="Asia" <?= ($item['continente'] ?? '') == 'Asia' ? 'selected' : '' ?>>Asia</option>
                                    <option value="África" <?= ($item['continente'] ?? '') == 'África' ? 'selected' : '' ?>>África</option>
                                    <option value="Oceanía" <?= ($item['continente'] ?? '') == 'Oceanía' ? 'selected' : '' ?>>Oceanía</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="moneda" class="form-label fw-semibold">Moneda</label>
                                <input type="text" class="form-control" id="moneda" name="moneda" 
                                       value="<?= htmlspecialchars($item['moneda'] ?? '') ?>" 
                                       placeholder="Dólar, Euro, Peso">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="idioma" class="form-label fw-semibold">Idioma Principal</label>
                                <input type="text" class="form-control" id="idioma" name="idioma" 
                                       value="<?= htmlspecialchars($item['idioma'] ?? '') ?>" 
                                       placeholder="Español, Inglés, Francés">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=paises" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar País
        </button>
    </div>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>