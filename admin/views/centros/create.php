<?php $title = 'Crear Centro Cultural'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Crear Centro Cultural</h1>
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
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="resumen" class="form-label">Resumen</label>
                        <textarea class="form-control" id="resumen" name="resumen" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="5"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sitio_web" class="form-label">Sitio Web</label>
                        <input type="url" class="form-control" id="sitio_web" name="sitio_web">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_centro_id" class="form-label">Tipo de Centro</label>
                        <select class="form-select" id="tipo_centro_id" name="tipo_centro_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->tipos_centros as $tipo): ?>
                                <option value="<?= $tipo['id'] ?>"><?= htmlspecialchars($tipo['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pais_id" class="form-label">País</label>
                        <select class="form-select" id="pais_id" name="pais_id">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($this->paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>"><?= htmlspecialchars($pais['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="provincia_id" class="form-label">Provincia</label>
                        <select class="form-select" id="provincia_id" name="provincia_id" disabled>
                            <option value="">Primero seleccione un país...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ciudad_id" class="form-label">Ciudad</label>
                        <select class="form-select" id="ciudad_id" name="ciudad_id" disabled>
                            <option value="">Primero seleccione una provincia...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Coordenadas</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="latitud" class="form-label">Latitud</label>
                                <input type="number" step="0.00000001" class="form-control" id="latitud" name="latitud" placeholder="-34.58750000">
                            </div>
                            <div class="col-md-6">
                                <label for="longitud" class="form-label">Longitud</label>
                                <input type="number" step="0.00000001" class="form-control" id="longitud" name="longitud" placeholder="-58.39740000">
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
                                <option value="<?= htmlspecialchars($img['ruta_archivo']) ?>">
                                    <?= htmlspecialchars($img['nombre_archivo']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Seleccione un logo de centros culturales subido previamente</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="estado" name="estado" checked>
                            <label class="form-check-label" for="estado">
                                Activo
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="destacado" name="destacado">
                            <label class="form-check-label" for="destacado">
                                Centro Destacado
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar Centro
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
    
    paisSelect.addEventListener('change', function() {
        const paisId = this.value;
        
        // Reset provincia and ciudad
        provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
        provinciaSelect.disabled = true;
        ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
        ciudadSelect.disabled = true;
        
        if (!paisId) {
            provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
            return;
        }
        
        fetch(`<?= BASE_URL ?>ajax/get-provincias.php?pais_id=${paisId}`)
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
        
        // Reset ciudad
        ciudadSelect.innerHTML = '<option value="">Cargando...</option>';
        ciudadSelect.disabled = true;
        
        if (!provinciaId) {
            ciudadSelect.innerHTML = '<option value="">Primero seleccione una provincia...</option>';
            return;
        }
        
        fetch(`<?= BASE_URL ?>ajax/get-ciudades.php?provincia_id=${provinciaId}`)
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
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>