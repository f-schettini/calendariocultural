<?php $title = 'Editar Noticia'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Noticia</h1>
    <a href="<?= BASE_URL ?>noticias" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($item['titulo'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resumen" class="form-label">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"><?= htmlspecialchars($item['resumen'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contenido" class="form-label">Contenido *</label>
                        <textarea class="form-control" id="contenido" name="contenido" rows="8" required><?= htmlspecialchars($item['contenido'] ?? '') ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="fecha_publicacion" class="form-label">Fecha Publicación</label>
                        <input type="datetime-local" class="form-control" id="fecha_publicacion" name="fecha_publicacion" 
                               value="<?= ($item['fecha_publicacion'] ?? '') ? date('Y-m-d\TH:i', strtotime($item['fecha_publicacion'])) : '' ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->categorias as $categoria): ?>
                                <option value="<?= $categoria['id'] ?>" <?= ($item['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" <?= ($item['pais_id'] ?? '') == $pais['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pais['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="provincia_id" class="form-label">Provincia</label>
                        <select class="form-select" id="provincia_id" name="provincia_id">
                            <option value="">Cargando...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ciudad_id" class="form-label">Ciudad</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id">
                            <option value="">Cargando...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagen_destacada" class="form-label">Imagen Destacada</label>
                        <select class="form-select" id="imagen_destacada" name="imagen_destacada">
                            <option value="">Sin imagen...</option>
                            <?php 
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->query("SELECT * FROM imagenes WHERE tipo_entidad = 'noticia' ORDER BY nombre_archivo");
                            $imagenes = $stmt->fetchAll();
                            foreach ($imagenes as $img): ?>
                                <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>" <?= ($item['imagen_destacada'] ?? '') == $img['ruta_archivo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($img['nombre_archivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Seleccione una imagen de noticias subida previamente</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="estado" name="estado" <?= ($item['estado'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="estado">
                                Activa
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="destacado" name="destacado" <?= ($item['destacado'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="destacado">
                                Noticia Destacada
                            </label>
                        </div>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>SEO y Metatags</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="meta_titulo" class="form-label">Meta Título</label>
                                <input type="text" class="form-control" id="meta_titulo" name="meta_titulo" 
                                       value="<?= htmlspecialchars($metatags['titulo'] ?? '') ?>" maxlength="60">
                                <div class="form-text">Máximo 60 caracteres. Si está vacío, se usará el título de la noticia</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_descripcion" class="form-label">Meta Descripción</label>
                                <textarea class="form-control" id="meta_descripcion" name="meta_descripcion" 
                                          rows="3" maxlength="160"><?= htmlspecialchars($metatags['descripcion'] ?? '') ?></textarea>
                                <div class="form-text">Máximo 160 caracteres. Si está vacío, se usará el resumen de la noticia</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label">Palabras Clave</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="<?= htmlspecialchars($metatags['keywords'] ?? '') ?>">
                                <div class="form-text">Separar con comas. Ej: noticias, cultura, actualidad</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_slug" class="form-label">URL Amigable (Slug)</label>
                                <input type="text" class="form-control" id="meta_slug" name="meta_slug" 
                                       value="<?= htmlspecialchars($metatags['slug'] ?? '') ?>">
                                <div class="form-text">Solo letras, números y guiones. Si está vacío, se generará automáticamente</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Noticia
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
// Inicializar CKEditor para contenido
ClassicEditor
    .create(document.querySelector('#contenido'), {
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

// Inicializar CKEditor para resumen (más simple)
ClassicEditor
    .create(document.querySelector('#resumen'), {
        toolbar: ['bold', 'italic', 'link', '|', 'undo', 'redo']
    })
    .catch(error => {
        console.error(error);
    });

document.addEventListener('DOMContentLoaded', function() {
    const paisSelect = document.getElementById('pais_id');
    const provinciaSelect = document.getElementById('provincia_id');
    const ciudadSelect = document.getElementById('ciudad_id');
    const currentProvinciaId = '<?= $item['provincia_id'] ?? '' ?>';
    const currentCiudadId = '<?= $item['ciudad_id'] ?? '' ?>';
    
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
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>