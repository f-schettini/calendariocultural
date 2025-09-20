<?php $title = 'Editar Centro Cultural'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Editar Centro Cultural</h1>
    <a href="<?= BASE_URL ?>centros" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($item['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resumen" class="form-label">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"><?= htmlspecialchars($item['resumen'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="5"><?= htmlspecialchars($item['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="2"><?= htmlspecialchars($item['direccion'] ?? '') ?></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($item['telefono'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sitio_web" class="form-label">Sitio Web</label>
                        <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="<?= htmlspecialchars($item['sitio_web'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_centro_id" class="form-label">Tipo de Centro</label>
                        <select class="form-select" id="tipo_centro_id" name="tipo_centro_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->tipos_centros as $tipo): ?>
                                <option value="<?= $tipo['id'] ?>" <?= ($item['tipo_centro_id'] ?? '') == $tipo['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tipo['nombre']) ?>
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
                        <label class="form-label">Coordenadas</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="latitud" class="form-label">Latitud</label>
                                <input type="number" step="0.00000001" class="form-control" id="latitud" name="latitud" 
                                       value="<?= $item['latitud'] ?? '' ?>" placeholder="-34.58750000">
                            </div>
                            <div class="col-md-6">
                                <label for="longitud" class="form-label">Longitud</label>
                                <input type="number" step="0.00000001" class="form-control" id="longitud" name="longitud" 
                                       value="<?= $item['longitud'] ?? '' ?>" placeholder="-58.39740000">
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="openMapSelector()">
                            <i class="bi bi-geo-alt"></i> Seleccionar en mapa
                        </button>
                    </div>
                    
                    <!-- Modal para selector de mapa -->
                    <div class="modal fade" id="mapModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Seleccionar Ubicación</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div id="map" style="height: 400px;"></div>
                                    <div class="mt-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Latitud seleccionada:</label>
                                                <input type="text" class="form-control" id="selectedLat" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Longitud seleccionada:</label>
                                                <input type="text" class="form-control" id="selectedLng" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="button" class="btn btn-primary" onclick="useSelectedCoordinates()">Usar Coordenadas</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo</label>
                        <select class="form-select" id="logo" name="logo">
                            <option value="">Sin logo...</option>
                            <?php 
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->query("SELECT * FROM imagenes WHERE tipo_entidad = 'centro_cultural' ORDER BY nombre_archivo");
                            $imagenes = $stmt->fetchAll();
                            foreach ($imagenes as $img): ?>
                                <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>" data-filename="<?= htmlspecialchars($img['nombre_archivo']) ?>" <?= ($item['logo'] ?? '') == $img['ruta_archivo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($img['nombre_archivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Seleccione un logo de centros culturales subido previamente</div>
                        
                        <!-- Vista previa del logo -->
                        <div id="logoPreview" class="mt-3" style="display: none;">
                            <div class="card" style="max-width: 200px;">
                                <img id="logoImage" src="" alt="Vista previa" class="card-img-top" style="height: 120px; object-fit: contain; background-color: #f8f9fa;">
                                <div class="card-body p-2">
                                    <small class="text-muted" id="logoFilename"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="estado" name="estado" <?= ($item['estado'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="estado">
                                Activo
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="destacado" name="destacado" <?= ($item['destacado'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="destacado">
                                Centro Destacado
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
                                <div class="form-text">Máximo 60 caracteres. Si está vacío, se usará el nombre del centro</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_descripcion" class="form-label">Meta Descripción</label>
                                <textarea class="form-control" id="meta_descripcion" name="meta_descripcion" 
                                          rows="3" maxlength="160"><?= htmlspecialchars($metatags['descripcion'] ?? '') ?></textarea>
                                <div class="form-text">Máximo 160 caracteres. Si está vacío, se usará el resumen del centro</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label">Palabras Clave</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="<?= htmlspecialchars($metatags['keywords'] ?? '') ?>">
                                <div class="form-text">Separar con comas. Ej: museo, arte, cultura</div>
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
                    <i class="bi bi-save"></i> Actualizar Centro
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let map;
let marker;
let selectedCoordinates = null;

function initMap() {
    // Coordenadas por defecto (Buenos Aires)
    const defaultLocation = [-34.6037, -58.3816];
    
    map = L.map('map').setView(defaultLocation, 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    marker = L.marker(defaultLocation, { draggable: true }).addTo(map);
    
    // Actualizar coordenadas cuando se mueve el marcador
    marker.on('dragend', function(e) {
        const position = e.target.getLatLng();
        selectedCoordinates = {
            lat: position.lat,
            lng: position.lng
        };
        updateSelectedCoordinates();
    });
    
    // Permitir hacer clic en el mapa para mover el marcador
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        selectedCoordinates = {
            lat: e.latlng.lat,
            lng: e.latlng.lng
        };
        updateSelectedCoordinates();
    });
}

function openMapSelector() {
    const modal = new bootstrap.Modal(document.getElementById('mapModal'));
    modal.show();
    
    // Inicializar mapa cuando se abre el modal
    setTimeout(() => {
        if (!map) {
            initMap();
        }
        google.maps.event.trigger(map, 'resize');
        
        // Si ya hay coordenadas, centrar el mapa ahí
        const currentLat = document.getElementById('latitud').value;
        const currentLng = document.getElementById('longitud').value;
        
        if (currentLat && currentLng) {
            const currentLocation = [parseFloat(currentLat), parseFloat(currentLng)];
            map.setView(currentLocation, 13);
            marker.setLatLng(currentLocation);
            selectedCoordinates = { lat: parseFloat(currentLat), lng: parseFloat(currentLng) };
            updateSelectedCoordinates();
        }
    }, 300);
}

function updateSelectedCoordinates() {
    if (selectedCoordinates) {
        document.getElementById('selectedLat').value = selectedCoordinates.lat.toFixed(8);
        document.getElementById('selectedLng').value = selectedCoordinates.lng.toFixed(8);
    }
}

function useSelectedCoordinates() {
    if (selectedCoordinates) {
        document.getElementById('latitud').value = selectedCoordinates.lat.toFixed(8);
        document.getElementById('longitud').value = selectedCoordinates.lng.toFixed(8);
        
        const modal = bootstrap.Modal.getInstance(document.getElementById('mapModal'));
        modal.hide();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const paisSelect = document.getElementById('pais_id');
    const provinciaSelect = document.getElementById('provincia_id');
    const ciudadSelect = document.getElementById('ciudad_id');
    const currentProvinciaId = '<?= $item['provincia_id'] ?? '' ?>';
    const currentCiudadId = '<?= $item['ciudad_id'] ?? '' ?>';
    const logoSelect = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');
    const logoImage = document.getElementById('logoImage');
    const logoFilename = document.getElementById('logoFilename');
    
    // Manejar cambio de logo
    logoSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const logoPath = selectedOption.value;
        const filename = selectedOption.getAttribute('data-filename');
        
        if (logoPath && filename) {
            logoImage.src = '<?= BASE_URL ?>' + logoPath;
            logoFilename.textContent = filename;
            logoPreview.style.display = 'block';
        } else {
            logoPreview.style.display = 'none';
        }
    });
    
    // Mostrar logo actual si existe
    const currentLogo = logoSelect.value;
    if (currentLogo) {
        const selectedOption = logoSelect.options[logoSelect.selectedIndex];
        const filename = selectedOption.getAttribute('data-filename');
        if (filename) {
            logoImage.src = '<?= BASE_URL ?>' + currentLogo;
            logoFilename.textContent = filename;
            logoPreview.style.display = 'block';
        }
    }
    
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
                
                // Load cities if provincia is selected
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
    
    // Handle changes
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
    
    // Auto-generar slug cuando cambie el nombre
    document.getElementById('nombre').addEventListener('input', function() {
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