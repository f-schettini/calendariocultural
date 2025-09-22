// Centros Culturales - Frontend
document.addEventListener('DOMContentLoaded', () => {
    console.log('Centros culturales page loaded');
    
    // Mock data
    const mockCentros = [
        {
            id: 1,
            nombre: 'Museo Nacional del Ecuador',
            tipo_nombre: 'Museo',
            descripcion: 'El museo más importante del país con colecciones arqueológicas y artísticas únicas.',
            direccion: 'Av. Patria y 6 de Diciembre',
            ciudad_nombre: 'Quito',
            pais_nombre: 'Ecuador',
            telefono: '+593 2 123-4567',
            logo: null
        },
        {
            id: 2,
            nombre: 'Teatro Sucre',
            tipo_nombre: 'Teatro',
            descripcion: 'Teatro histórico con las mejores presentaciones artísticas de la ciudad.',
            direccion: 'Plaza del Teatro',
            ciudad_nombre: 'Quito',
            pais_nombre: 'Ecuador',
            telefono: '+593 2 987-6543',
            logo: null
        },
        {
            id: 3,
            nombre: 'Biblioteca Nacional',
            tipo_nombre: 'Biblioteca',
            descripcion: 'La biblioteca más grande del país con millones de volúmenes.',
            direccion: 'Av. 12 de Octubre',
            ciudad_nombre: 'Quito',
            pais_nombre: 'Ecuador',
            telefono: '+593 2 555-0123',
            logo: null
        }
    ];

    // Initialize page
    try {
        loadCentros();
        initializeFilters();
        initializeMap();
    } catch (error) {
        console.error('Error initializing centros culturales:', error);
        hideLoading();
    }

    function loadCentros() {
        const container = document.getElementById('centrosContainer');
        const loading = document.getElementById('loading');
        
        console.log('loadCentros called, container:', container, 'loading:', loading);
        
        if (!container) {
            console.error('centrosContainer not found');
            return;
        }
        
        // Show loading
        if (loading) {
            loading.style.display = 'block';
        }
        container.style.display = 'none';
        
        // Simulate loading delay
        setTimeout(() => {
            try {
                container.innerHTML = mockCentros.map(centro => createCentroCard(centro)).join('');
                updateCounts(mockCentros.length);
                
                // Hide loading
                if (loading) {
                    loading.style.display = 'none';
                }
                container.style.display = 'block';
                console.log('Centros loaded successfully');
            } catch (error) {
                console.error('Error loading centros:', error);
                hideLoading();
            }
        }, 500);
    }
    
    function hideLoading() {
        const loading = document.getElementById('loading');
        const container = document.getElementById('centrosContainer');
        
        if (loading) loading.style.display = 'none';
        if (container) {
            container.style.display = 'block';
            container.innerHTML = '<div class="col-12"><div class="alert alert-warning">Error al cargar los centros culturales</div></div>';
        }
    }

    function createCentroCard(centro) {
        const imagenUrl = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkNlbnRybyBDdWx0dXJhbDwvdGV4dD48L3N2Zz4=';

        return `
            <div class="col-sm-6 col-lg-4 col-xl-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="${imagenUrl}" class="card-img-top" alt="${centro.nombre}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">${centro.nombre}</h5>
                            <span class="badge bg-primary">${centro.tipo_nombre}</span>
                        </div>
                        <p class="card-text text-muted small flex-grow-1">${centro.descripcion}</p>
                        <div class="mt-auto">
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-geo-alt me-2 text-muted"></i>
                                <small class="text-muted">${centro.direccion}</small>
                            </div>
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-map me-2 text-muted"></i>
                                <small class="text-muted">${centro.ciudad_nombre}, ${centro.pais_nombre}</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone me-2 text-muted"></i>
                                <small class="text-muted">${centro.telefono}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function updateCounts(count) {
        const totalCentros = document.getElementById('totalCentros');
        const resultCount = document.getElementById('resultCount');
        
        if (totalCentros) totalCentros.textContent = `(${count})`;
        if (resultCount) resultCount.textContent = count;
    }

    function initializeFilters() {
        // Country selector
        const paisSelector = document.getElementById('paisSelector');
        if (paisSelector) {
            paisSelector.innerHTML = `
                <option value="">Todos los países</option>
                <option value="1">Ecuador</option>
                <option value="2">Colombia</option>
                <option value="3">Perú</option>
            `;
        }

        // Province selector
        const provinciaSelector = document.getElementById('provinciaSelector');
        if (provinciaSelector) {
            provinciaSelector.innerHTML = `
                <option value="">Todas las provincias</option>
                <option value="1">Pichincha</option>
                <option value="2">Guayas</option>
                <option value="3">Azuay</option>
            `;
        }

        // City selector
        const ciudadSelector = document.getElementById('ciudadSelector');
        if (ciudadSelector) {
            ciudadSelector.innerHTML = `
                <option value="">Todas las ciudades</option>
                <option value="1">Quito</option>
                <option value="2">Guayaquil</option>
                <option value="3">Cuenca</option>
            `;
        }
    }

    function initializeMap() {
        try {
            if (typeof L !== 'undefined') {
                const map = L.map('map').setView([-0.2201641, -78.5123274], 6);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Add sample markers
                mockCentros.forEach(centro => {
                    const lat = -0.2201641 + (Math.random() - 0.5) * 2;
                    const lng = -78.5123274 + (Math.random() - 0.5) * 2;
                    
                    L.marker([lat, lng])
                        .bindPopup(`<strong>${centro.nombre}</strong><br>${centro.direccion}`)
                        .addTo(map);
                });
            }
        } catch (error) {
            console.log('Map initialization failed:', error);
        }
    }

    // Global functions
    window.toggleViewMode = function(mode) {
        const container = document.getElementById('centrosContainer');
        const gridBtn = document.querySelector('[data-view="grid"]');
        const listBtn = document.querySelector('[data-view="list"]');
        
        if (gridBtn && listBtn) {
            gridBtn.classList.toggle('active', mode === 'grid');
            listBtn.classList.toggle('active', mode === 'list');
        }
    };
});