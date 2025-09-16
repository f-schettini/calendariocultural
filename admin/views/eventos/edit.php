<?php $title = 'Editar Evento'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Evento</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=eventos">Eventos</a> / Editar
            </div>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger kt-animate">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Información del Evento</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="titulo" class="form-label fw-semibold">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               value="<?= htmlspecialchars($evento['titulo'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="resumen" class="form-label fw-semibold">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"><?= htmlspecialchars($evento['resumen'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Descripción *</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="6" required><?= htmlspecialchars($evento['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="fecha_inicio" class="form-label fw-semibold">Fecha y Hora Inicio *</label>
                                <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                                       value="<?= date('Y-m-d\TH:i', strtotime($evento['fecha_inicio'] ?? '')) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="fecha_fin" class="form-label fw-semibold">Fecha y Hora Fin</label>
                                <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin" 
                                       value="<?= $evento['fecha_fin'] ? date('Y-m-d\TH:i', strtotime($evento['fecha_fin'])) : '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="direccion" class="form-label fw-semibold">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" 
                               value="<?= htmlspecialchars($evento['direccion'] ?? '') ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="precio" class="form-label fw-semibold">Precio</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio" name="precio" 
                                           step="0.01" min="0" value="<?= $evento['precio'] ?? '' ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="capacidad_maxima" class="form-label fw-semibold">Capacidad Máxima</label>
                                <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima" 
                                       min="1" value="<?= $evento['capacidad_maxima'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="imagen_destacada" class="form-label fw-semibold">Imagen del Evento</label>
                                <select class="form-select" id="imagen_destacada" name="imagen_destacada">
                                    <option value="">Sin imagen...</option>
                                    <?php 
                                    $db = Database::getInstance()->getConnection();
                                    $stmt = $db->query("SELECT * FROM imagenes WHERE tipo_entidad = 'evento' ORDER BY nombre_archivo");
                                    $imagenes = $stmt->fetchAll();
                                    foreach ($imagenes as $img): ?>
                                        <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>" 
                                                <?= ($evento['imagen_destacada'] ?? '') == $img['ruta_archivo'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($img['nombre_archivo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Seleccione una imagen de eventos subida previamente</div>
                                <div id="imagen-preview" class="mt-2" style="display: none;">
                                    <img id="preview-img" src="" alt="Vista previa" class="img-thumbnail" style="max-width: 150px; max-height: 100px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            

        </div>
        
        <div class="col-xl-4">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Clasificación</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="categoria_evento_id" class="form-label fw-semibold">Categoría *</label>
                        <select class="form-select" id="categoria_id" name="categoria_id" required>
                            <option value="">Sin categoría</option>
                            <?php foreach ($this->categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" 
                                        <?= ($evento['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="pais_id" class="form-label fw-semibold">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar país...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" 
                                        <?= ($evento['pais_id'] ?? '') == $pais['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pais['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="provincia_id" class="form-label fw-semibold">Provincia</label>
                        <select class="form-select" id="provincia_id" name="provincia_id">
                            <option value="">Cargando...</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="ciudad_id" class="form-label fw-semibold">Ciudad</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id">
                            <option value="">Cargando...</option>
                        </select>
                    </div>
                    

                    
                    <div class="mb-4">
                        <label for="centro_cultural_id" class="form-label fw-semibold">Centro Cultural</label>
                        <select class="form-select" id="centro_cultural_id" name="centro_cultural_id">
                            <option value="">Seleccionar centro...</option>
                            <?php foreach ($this->centros as $centro): ?>
                                <option value="<?= $centro['id'] ?>" 
                                        <?= ($evento['centro_cultural_id'] ?? '') == $centro['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($centro['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div id="centro-info" class="mb-4" style="display: none;">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="bi bi-building"></i> Información del Centro Cultural</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Nombre:</strong> <span id="centro-nombre"></span></p>
                                        <p><strong>Tipo:</strong> <span id="centro-tipo"></span></p>
                                        <p><strong>Teléfono:</strong> <span id="centro-telefono"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Email:</strong> <span id="centro-email"></span></p>
                                        <p><strong>Ubicación:</strong> <span id="centro-ubicacion"></span></p>
                                        <p><strong>Dirección:</strong> <span id="centro-direccion"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Configuración</h3>
                </div>
                <div class="kt-card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="estado" name="estado" 
                               <?= ($evento['estado'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="estado">
                            Evento Activo
                        </label>
                    </div>
                    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="destacado" name="destacado" 
                               <?= ($evento['destacado'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="destacado">
                            Evento Destacado
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=eventos" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Evento
        </button>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
// Inicializar CKEditor para resumen (simple)
ClassicEditor
    .create(document.querySelector('#resumen'), {
        toolbar: ['bold', 'italic', 'link', '|', 'undo', 'redo']
    })
    .catch(error => {
        console.error(error);
    });

// Inicializar CKEditor para descripción (completo)
ClassicEditor
    .create(document.querySelector('#descripcion'), {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
        heading: {
            options: [
                { model: 'paragraph', title: 'Párrafo', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Título 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Título 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Título 3', class: 'ck-heading_heading3' }
            ]
        }
    })
    .catch(error => {
        console.error(error);
    });

// Jerarquía geográfica
const paisSelect = document.getElementById('pais_id');
const provinciaSelect = document.getElementById('provincia_id');
const ciudadSelect = document.getElementById('ciudad_id');
const currentProvinciaId = '<?= $evento['provincia_id'] ?? '' ?>';
const currentCiudadId = '<?= $evento['ciudad_id'] ?? '' ?>';

function loadProvincias(paisId, selectProvinciaId = null) {
    if (!paisId) {
        provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
        provinciaSelect.disabled = true;
        ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
        ciudadSelect.disabled = true;
        return;
    }
    
    provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
    provinciaSelect.disabled = true;
    
    fetch(`<?= BASE_URL ?>ajax/get-provincias.php?pais_id=${paisId}`)
        .then(response => response.json())
        .then(provincias => {
            provinciaSelect.innerHTML = '<option value="">Seleccionar provincia...</option>';
            
            if (Array.isArray(provincias)) {
                provincias.forEach(provincia => {
                    const option = document.createElement('option');
                    option.value = provincia.id;
                    option.textContent = provincia.nombre;
                    if (selectProvinciaId && provincia.id == selectProvinciaId) {
                        option.selected = true;
                    }
                    provinciaSelect.appendChild(option);
                });
            }
            
            provinciaSelect.disabled = false;
            
            if (selectProvinciaId) {
                loadCiudades(selectProvinciaId, currentCiudadId);
            }
        })
        .catch(error => {
            console.error('Error loading provinces:', error);
            provinciaSelect.innerHTML = '<option value="">Error cargando provincias</option>';
        });
}

function loadCiudades(provinciaId, selectCiudadId = null) {
    if (!provinciaId) {
        ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
        ciudadSelect.disabled = true;
        return;
    }
    
    ciudadSelect.innerHTML = '<option value="">Cargando...</option>';
    ciudadSelect.disabled = true;
    
    fetch(`<?= BASE_URL ?>ajax/get-ciudades.php?provincia_id=${provinciaId}`)
        .then(response => response.json())
        .then(ciudades => {
            ciudadSelect.innerHTML = '<option value="">Seleccionar ciudad...</option>';
            
            if (Array.isArray(ciudades)) {
                ciudades.forEach(ciudad => {
                    const option = document.createElement('option');
                    option.value = ciudad.id;
                    option.textContent = ciudad.nombre;
                    if (selectCiudadId && ciudad.id == selectCiudadId) {
                        option.selected = true;
                    }
                    ciudadSelect.appendChild(option);
                });
            }
            
            ciudadSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error loading cities:', error);
            ciudadSelect.innerHTML = '<option value="">Error cargando ciudades</option>';
        });
}

// Load initial data
const initialPaisId = paisSelect.value;
if (initialPaisId) {
    loadProvincias(initialPaisId, currentProvinciaId);
} else {
    provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
    provinciaSelect.disabled = true;
    ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
    ciudadSelect.disabled = true;
}

paisSelect.addEventListener('change', function() {
    loadProvincias(this.value);
});

provinciaSelect.addEventListener('change', function() {
    loadCiudades(this.value);
});

// Cargar información del centro cultural
const centroSelect = document.getElementById('centro_cultural_id');
const centroInfo = document.getElementById('centro-info');

function loadCentroInfo(centroId) {
    if (!centroId) {
        centroInfo.style.display = 'none';
        return;
    }
    
    fetch(`<?= BASE_URL ?>ajax/get-centro-cultural.php?centro_id=${centroId}`)
        .then(response => response.json())
        .then(centro => {
            if (centro.error) {
                console.error('Error:', centro.error);
                centroInfo.style.display = 'none';
                return;
            }
            
            document.getElementById('centro-nombre').textContent = centro.nombre || '-';
            document.getElementById('centro-tipo').textContent = centro.tipo_nombre || '-';
            document.getElementById('centro-telefono').textContent = centro.telefono || '-';
            document.getElementById('centro-email').textContent = centro.email || '-';
            document.getElementById('centro-direccion').textContent = centro.direccion || '-';
            
            const ubicacion = [];
            if (centro.ciudad_nombre) ubicacion.push(centro.ciudad_nombre);
            if (centro.provincia_nombre) ubicacion.push(centro.provincia_nombre);
            if (centro.pais_nombre) ubicacion.push(centro.pais_nombre);
            document.getElementById('centro-ubicacion').textContent = ubicacion.join(', ') || '-';
            
            centroInfo.style.display = 'block';
        })
        .catch(error => {
            console.error('Error loading centro:', error);
            centroInfo.style.display = 'none';
        });
}

// Cargar info del centro actual al cargar la página
const currentCentroId = centroSelect.value;
if (currentCentroId) {
    loadCentroInfo(currentCentroId);
}

centroSelect.addEventListener('change', function() {
    loadCentroInfo(this.value);
});

// Vista previa de imagen
const imagenSelect = document.getElementById('imagen_destacada');
const imagenPreview = document.getElementById('imagen-preview');
const previewImg = document.getElementById('preview-img');

imagenSelect.addEventListener('change', function() {
    const rutaImagen = this.value;
    
    if (rutaImagen) {
        previewImg.src = '<?= UPLOADS_URL ?>' + rutaImagen;
        imagenPreview.style.display = 'block';
    } else {
        imagenPreview.style.display = 'none';
    }
});

// Mostrar imagen actual al cargar
if (imagenSelect.value) {
    previewImg.src = '<?= UPLOADS_URL ?>' + imagenSelect.value;
    imagenPreview.style.display = 'block';
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>