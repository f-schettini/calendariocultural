<?php $title = 'Editar Ciudad'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Editar Ciudad</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / <a href="<?= BASE_URL ?>?page=ciudades">Ciudades</a> / Editar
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
                    <h3 class="kt-card-title">Información de la Ciudad</h3>
                </div>
                <div class="kt-card-body">
                    <div class="mb-4">
                        <label for="nombre" class="form-label fw-semibold">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($ciudad['nombre'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="pais_id" class="form-label fw-semibold">País *</label>
                        <select class="form-select" id="pais_id" name="pais_id" required>
                            <option value="">Seleccionar país...</option>
                            <?php foreach ($paises as $pais): ?>
                                <option value="<?= $pais['id'] ?>" 
                                        <?= ($ciudad['pais_id'] ?? '') == $pais['id'] ? 'selected' : '' ?>>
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
                        <label class="form-label fw-semibold">Coordenadas</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="latitud" class="form-label">Latitud</label>
                                <input type="number" class="form-control" id="latitud" name="latitud" 
                                       step="0.000001" value="<?= $ciudad['latitud'] ?? '' ?>" 
                                       placeholder="-0.180653">
                            </div>
                            <div class="col-md-6">
                                <label for="longitud" class="form-label">Longitud</label>
                                <input type="number" class="form-control" id="longitud" name="longitud" 
                                       step="0.000001" value="<?= $ciudad['longitud'] ?? '' ?>" 
                                       placeholder="-78.467834">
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
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end gap-3 mt-4">
        <a href="<?= BASE_URL ?>?page=ciudades" class="btn btn-light kt-btn">
            <i class="bi bi-arrow-left me-2"></i>Cancelar
        </a>
        <button type="submit" class="btn btn-primary kt-btn">
            <i class="bi bi-check-circle me-2"></i>Actualizar Ciudad
        </button>
    </div>
</form>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let map;
let marker;
let selectedCoordinates = null;

function initMap() {
    const defaultLocation = [-0.180653, -78.467834]; // Ecuador
    
    map = L.map('map').setView(defaultLocation, 6);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    marker = L.marker(defaultLocation, { draggable: true }).addTo(map);
    
    marker.on('dragend', function(e) {
        const position = e.target.getLatLng();
        selectedCoordinates = {
            lat: position.lat,
            lng: position.lng
        };
        updateSelectedCoordinates();
    });
    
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
    
    setTimeout(() => {
        if (!map) {
            initMap();
        }
        map.invalidateSize();
        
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
        document.getElementById('selectedLat').value = selectedCoordinates.lat.toFixed(6);
        document.getElementById('selectedLng').value = selectedCoordinates.lng.toFixed(6);
    }
}

function useSelectedCoordinates() {
    if (selectedCoordinates) {
        document.getElementById('latitud').value = selectedCoordinates.lat.toFixed(6);
        document.getElementById('longitud').value = selectedCoordinates.lng.toFixed(6);
        
        const modal = bootstrap.Modal.getInstance(document.getElementById('mapModal'));
        modal.hide();
    }
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paisSelect = document.getElementById('pais_id');
    const provinciaSelect = document.getElementById('provincia_id');
    const currentProvinciaId = '<?= $ciudad['provincia_id'] ?? '' ?>';
    
    function loadProvincias(paisId, selectProvinciaId = null) {
        if (!paisId) {
            provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
            provinciaSelect.disabled = true;
            return;
        }
        
        provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
        provinciaSelect.disabled = true;
        
        const url = `<?= BASE_URL ?>ajax/get-provincias.php?pais_id=${paisId}`;
        console.log('Loading provinces from:', url);
        
        fetch(url)
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Received data:', data);
                
                if (data.error) {
                    throw new Error(data.error);
                }
                
                provinciaSelect.innerHTML = '<option value="">Sin provincia...</option>';
                
                if (Array.isArray(data)) {
                    data.forEach(provincia => {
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
            })
            .catch(error => {
                console.error('Error loading provinces:', error);
                provinciaSelect.innerHTML = '<option value="">Error: ' + error.message + '</option>';
                provinciaSelect.disabled = false;
            });
    }
    
    // Load initial provinces if country is selected
    const initialPaisId = paisSelect.value;
    if (initialPaisId) {
        loadProvincias(initialPaisId, currentProvinciaId);
    } else {
        provinciaSelect.innerHTML = '<option value="">Primero seleccione un país...</option>';
        provinciaSelect.disabled = true;
    }
    
    // Handle country change
    paisSelect.addEventListener('change', function() {
        loadProvincias(this.value);
    });
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>