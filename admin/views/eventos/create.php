<?php $title = 'Crear Evento'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Crear Evento</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=eventos">Eventos</a> / Crear
            </div>
        </div>
        <div class="d-flex gap-3">
            <a href="<?= BASE_URL ?>?page=eventos" class="btn btn-light kt-btn">
                <i class="bi bi-arrow-left me-2"></i>Cancelar
            </a>
            <button type="submit" form="evento-form" class="btn btn-primary kt-btn">
                <i class="bi bi-check-circle me-2"></i>Crear Evento
            </button>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger kt-animate">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" id="evento-form">
    <input type="hidden" name="tipo_fecha" value="recurrente">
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
                               value="<?= htmlspecialchars($data['titulo'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="resumen" class="form-label fw-semibold">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"><?= htmlspecialchars($data['resumen'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-semibold">Descripción *</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="6" style="resize: vertical; min-height: 150px;" required><?= htmlspecialchars($data['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="precio" class="form-label fw-semibold">Precio</label>
                        <textarea class="form-control" id="precio" name="precio" rows="3"><?= htmlspecialchars($data['precio'] ?? '') ?></textarea>
                        <div class="form-text">Puede incluir precios de varias localidades, descuentos, etc.</div>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Centro Cultural</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="centro_cultural_id" class="form-label fw-semibold">Centro Cultural</label>
                        <select class="form-select" id="centro_cultural_id" name="centro_cultural_id">
                            <option value="">Seleccionar centro...</option>
                            <?php foreach ($centros as $centro): ?>
                                <option value="<?= $centro['id'] ?>" 
                                        <?= ($data['centro_cultural_id'] ?? '') == $centro['id'] ? 'selected' : '' ?>>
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
        </div>
        
        <div class="col-xl-4">
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Configuración</h3>
                </div>
                <div class="kt-card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="estado" name="estado" 
                               <?= isset($data['estado']) && $data['estado'] ? 'checked' : 'checked' ?>>
                        <label class="form-check-label fw-semibold" for="estado">
                            Evento Activo
                        </label>
                    </div>
                    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="destacado" name="destacado" 
                               <?= isset($data['destacado']) && $data['destacado'] ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="destacado">
                            Evento Destacado
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Fechas y Horarios</h3>
                </div>
                <div class="kt-card-body">
                    <!-- Días de la semana -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Días de la Semana</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="1" id="lunes">
                                    <label class="form-check-label" for="lunes">Lunes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="2" id="martes">
                                    <label class="form-check-label" for="martes">Martes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="3" id="miercoles">
                                    <label class="form-check-label" for="miercoles">Miércoles</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="4" id="jueves">
                                    <label class="form-check-label" for="jueves">Jueves</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="5" id="viernes">
                                    <label class="form-check-label" for="viernes">Viernes</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="6" id="sabado">
                                    <label class="form-check-label" for="sabado">Sábado</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="dias_semana[]" value="0" id="domingo">
                                    <label class="form-check-label" for="domingo">Domingo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-text">Seleccione los días si es un evento recurrente, o deje vacío para evento único</div>
                    </div>
                    
                    <!-- Horarios -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="hora_inicio" class="form-label fw-semibold">Hora de Inicio</label>
                                <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="<?= $data['hora_inicio'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="hora_fin" class="form-label fw-semibold">Hora de Fin</label>
                                <input type="time" class="form-control" id="hora_fin" name="hora_fin" value="<?= $data['hora_fin'] ?? '' ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Fechas -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_inicio" class="form-label fw-semibold">Fecha de Inicio *</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                                       value="<?= $data['fecha_inicio'] ?? '' ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_fin" class="form-label fw-semibold">Fecha de Fin</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" 
                                       value="<?= $data['fecha_fin'] ?? '' ?>">
                                <div class="form-text">Para eventos de varios días o período de recurrencia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Clasificación</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="categoria_id" class="form-label fw-semibold">Categoría</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="">Sin categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" 
                                        <?= ($data['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="pais_id" class="form-label fw-semibold">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar país...</option>
                            <?php foreach ($paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" 
                                        <?= ($data['pais_id'] ?? '') == $pais['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pais['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="provincia_id" class="form-label fw-semibold">Provincia</label>
                        <select class="form-select" id="provincia_id" name="provincia_id" disabled>
                            <option value="">Primero seleccione un país...</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="ciudad_id" class="form-label fw-semibold">Ciudad</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id" disabled>
                            <option value="">Primero seleccione una provincia...</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">SEO y Metatags</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-3">
                        <label for="meta_titulo" class="form-label fw-semibold">Meta Título</label>
                        <input type="text" class="form-control" id="meta_titulo" name="meta_titulo" 
                               value="<?= htmlspecialchars($metatags['titulo'] ?? '') ?>" maxlength="60">
                        <div class="form-text">Máximo 60 caracteres. Si está vacío, se usará el título del evento</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_descripcion" class="form-label fw-semibold">Meta Descripción</label>
                        <textarea class="form-control" id="meta_descripcion" name="meta_descripcion" 
                                  rows="3" maxlength="160"><?= htmlspecialchars($metatags['descripcion'] ?? '') ?></textarea>
                        <div class="form-text">Máximo 160 caracteres. Si está vacío, se usará el resumen del evento</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_keywords" class="form-label fw-semibold">Palabras Clave</label>
                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                               value="<?= htmlspecialchars($metatags['keywords'] ?? '') ?>">
                        <div class="form-text">Separar con comas. Ej: teatro, cultura, arte</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="meta_slug" class="form-label fw-semibold">URL Amigable (Slug)</label>
                        <input type="text" class="form-control" id="meta_slug" name="meta_slug" 
                               value="<?= htmlspecialchars($metatags['slug'] ?? '') ?>">
                        <div class="form-text">Solo letras, números y guiones. Si está vacío, se generará automáticamente</div>
                    </div>
                </div>
            </div>
            
            <div class="kt-card">
                <div class="kt-card-header">
                    <h3 class="kt-card-title">Imagen</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="imagen_destacada" class="form-label fw-semibold">Imagen Principal del Evento</label>
                        <select class="form-select" id="imagen_destacada" name="imagen_destacada">
                            <option value="">Sin imagen...</option>
                            <?php 
                            require_once __DIR__ . '/../../config/database.php';
                            $database = new Database();
                            $db = $database->getConnection();
                            $stmt = $db->query("SELECT * FROM imagenes WHERE tipo_entidad = 'evento' ORDER BY nombre_archivo");
                            $imagenes = $stmt->fetchAll();
                            foreach ($imagenes as $img): ?>
                                <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>" 
                                        <?= ($data['imagen_destacada'] ?? '') == $img['ruta_archivo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($img['nombre_archivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Seleccione una imagen de eventos subida previamente</div>
                        <div id="imagen-preview" class="mt-2" style="display: none;">
                            <img id="preview-img" src="" alt="Vista previa" class="img-thumbnail" style="max-width: 150px; max-height: 100px;">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Galería de Imágenes</label>
                        <div id="galeria-imagenes" class="border rounded p-3">
                            <div class="d-flex flex-wrap gap-2 mb-3" id="imagenes-seleccionadas">
                                <!-- Imágenes seleccionadas aparecerán aquí -->
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="agregar-imagen-galeria">
                                <i class="bi bi-plus"></i> Agregar imágenes a la galería
                            </button>
                        </div>
                        <div class="form-text">Seleccione múltiples imágenes para la galería del evento</div>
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
            <i class="bi bi-check-circle me-2"></i>Crear Evento
        </button>
    </div>
</form>

<script>
// Debug del formulario
document.getElementById('evento-form').addEventListener('submit', function(e) {
    console.log('Formulario enviado');
    
    // Verificar campos requeridos
    const titulo = document.getElementById('titulo').value;
    const descripcion = document.getElementById('descripcion').value;
    const fechaInicio = document.getElementById('fecha_inicio').value;
    
    console.log('Título:', titulo);
    console.log('Descripción:', descripcion);
    console.log('Fecha inicio:', fechaInicio);
    
    if (!titulo.trim()) {
        alert('El título es requerido');
        e.preventDefault();
        return false;
    }
    
    if (!descripcion.trim()) {
        alert('La descripción es requerida');
        e.preventDefault();
        return false;
    }
    
    if (!fechaInicio) {
        alert('La fecha de inicio es requerida');
        e.preventDefault();
        return false;
    }
    
    console.log('Formulario válido, enviando...');
});

// JavaScript para funcionalidades
const paisSelect = document.getElementById('pais_id');
const provinciaSelect = document.getElementById('provincia_id');
const ciudadSelect = document.getElementById('ciudad_id');
const centroSelect = document.getElementById('centro_cultural_id');
const centroInfo = document.getElementById('centro-info');
const imagenSelect = document.getElementById('imagen_destacada');
const imagenPreview = document.getElementById('imagen-preview');
const previewImg = document.getElementById('preview-img');

// Jerarquía geográfica
paisSelect.addEventListener('change', function() {
    const paisId = this.value;
    
    provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
    provinciaSelect.disabled = true;
    ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
    ciudadSelect.disabled = true;
    
    if (!paisId) {
        provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
        return;
    }
    
    fetch(`<?= AJAX_URL ?>get-provincias.php?pais_id=${paisId}`)
        .then(response => response.json())
        .then(provincias => {
            provinciaSelect.innerHTML = '<option value="">Seleccionar provincia...</option>';
            
            if (Array.isArray(provincias)) {
                provincias.forEach(provincia => {
                    const option = document.createElement('option');
                    option.value = provincia.id;
                    option.textContent = provincia.nombre;
                    provinciaSelect.appendChild(option);
                });
            }
            
            provinciaSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error loading provinces:', error);
            provinciaSelect.innerHTML = '<option value="">Error cargando provincias</option>';
        });
});

provinciaSelect.addEventListener('change', function() {
    const provinciaId = this.value;
    
    ciudadSelect.innerHTML = '<option value="">Cargando...</option>';
    ciudadSelect.disabled = true;
    
    if (!provinciaId) {
        ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
        return;
    }
    
    fetch(`<?= AJAX_URL ?>get-ciudades.php?provincia_id=${provinciaId}`)
        .then(response => response.json())
        .then(ciudades => {
            ciudadSelect.innerHTML = '<option value="">Seleccionar ciudad...</option>';
            
            if (Array.isArray(ciudades)) {
                ciudades.forEach(ciudad => {
                    const option = document.createElement('option');
                    option.value = ciudad.id;
                    option.textContent = ciudad.nombre;
                    ciudadSelect.appendChild(option);
                });
            }
            
            ciudadSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error loading cities:', error);
            ciudadSelect.innerHTML = '<option value="">Error cargando ciudades</option>';
        });
});

// Centro cultural info
centroSelect.addEventListener('change', function() {
    const centroId = this.value;
    
    if (!centroId) {
        centroInfo.style.display = 'none';
        return;
    }
    
    fetch(`<?= AJAX_URL ?>get-centro-cultural.php?centro_id=${centroId}`)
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
});

// Vista previa imagen
imagenSelect.addEventListener('change', function() {
    const rutaImagen = this.value;
    
    if (rutaImagen) {
        previewImg.src = '<?= UPLOADS_URL ?>' + rutaImagen;
        imagenPreview.style.display = 'block';
    } else {
        imagenPreview.style.display = 'none';
    }
});

if (imagenSelect.value) {
    previewImg.src = '<?= UPLOADS_URL ?>' + imagenSelect.value;
    imagenPreview.style.display = 'block';
}

// Función para generar slug
function generateSlug(text) {
    return text
        .toLowerCase()
        .replace(/á/g, 'a')
        .replace(/é/g, 'e')
        .replace(/í/g, 'i')
        .replace(/ó/g, 'o')
        .replace(/ú/g, 'u')
        .replace(/ñ/g, 'n')
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
}

// Auto-generar slug cuando cambie el título
document.getElementById('titulo').addEventListener('input', function() {
    const slugField = document.getElementById('meta_slug');
    if (!slugField.value || slugField.dataset.autoGenerated === 'true') {
        slugField.value = generateSlug(this.value);
        slugField.dataset.autoGenerated = 'true';
    }
});

// Marcar como manual si el usuario edita el slug
document.getElementById('meta_slug').addEventListener('input', function() {
    this.dataset.autoGenerated = 'false';
});



// Manejo de galería de imágenes
const agregarImagenBtn = document.getElementById('agregar-imagen-galeria');
const imagenesSeleccionadas = document.getElementById('imagenes-seleccionadas');
let galeriaImagenes = [];

agregarImagenBtn.addEventListener('click', function() {
    // Crear modal para selección de imágenes
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Seleccionar Imágenes para Galería</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="imagenes-disponibles">
                        <!-- Imágenes disponibles -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="confirmar-seleccion">Agregar Seleccionadas</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Cargar imágenes disponibles
    const imagenesDisponibles = modal.querySelector('#imagenes-disponibles');
    <?php foreach ($imagenes as $img): ?>
    const imgDiv = document.createElement('div');
    imgDiv.className = 'col-md-3 mb-3';
    imgDiv.innerHTML = `
        <div class="card">
            <img src="<?= UPLOADS_URL ?><?= htmlspecialchars($img['ruta_archivo']) ?>" class="card-img-top" style="height: 100px; object-fit: cover;">
            <div class="card-body p-2">
                <div class="form-check">
                    <input class="form-check-input imagen-check" type="checkbox" value="<?= htmlspecialchars($img['ruta_archivo']) ?>" id="img-<?= $img['id'] ?>">
                    <label class="form-check-label small" for="img-<?= $img['id'] ?>">
                        <?= htmlspecialchars($img['nombre_archivo']) ?>
                    </label>
                </div>
            </div>
        </div>
    `;
    imagenesDisponibles.appendChild(imgDiv);
    <?php endforeach; ?>
    
    // Mostrar modal
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Confirmar selección
    modal.querySelector('#confirmar-seleccion').addEventListener('click', function() {
        const seleccionadas = modal.querySelectorAll('.imagen-check:checked');
        seleccionadas.forEach(checkbox => {
            if (!galeriaImagenes.includes(checkbox.value)) {
                galeriaImagenes.push(checkbox.value);
                agregarImagenAGaleria(checkbox.value);
            }
        });
        bsModal.hide();
        modal.remove();
    });
    
    modal.addEventListener('hidden.bs.modal', function() {
        modal.remove();
    });
});

function agregarImagenAGaleria(rutaImagen) {
    const imgElement = document.createElement('div');
    imgElement.className = 'position-relative';
    imgElement.innerHTML = `
        <img src="<?= UPLOADS_URL ?>" + rutaImagen + "" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle p-1" style="width: 20px; height: 20px; font-size: 10px;" onclick="eliminarImagenGaleria('" + rutaImagen + "', this)">
            <i class="bi bi-x"></i>
        </button>
        <input type="hidden" name="galeria_imagenes[]" value="" + rutaImagen + "">
    `;
    imagenesSeleccionadas.appendChild(imgElement);
}

function eliminarImagenGaleria(rutaImagen, boton) {
    galeriaImagenes = galeriaImagenes.filter(img => img !== rutaImagen);
    boton.parentElement.remove();
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>