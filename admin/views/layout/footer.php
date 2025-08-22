            </main>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function searchTable(inputId, tableId) {
        const input = document.getElementById(inputId);
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            
            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length - 1; j++) {
                    if (cells[j].textContent.toLowerCase().includes(filter)) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        });
    }
    
    function initCascadeSelects() {
        const paisSelect = document.getElementById('pais_id');
        const provinciaSelect = document.getElementById('provincia_id');
        const ciudadSelect = document.getElementById('ciudad_id');
        
        if (paisSelect && ciudadSelect) {
            paisSelect.addEventListener('change', function() {
                const paisId = this.value;
                ciudadSelect.innerHTML = '<option value="">Seleccionar...</option>';
                ciudadSelect.disabled = !paisId;
                
                if (paisId) {
                    fetch(`<?= BASE_URL ?>ajax/ubicaciones.php?action=ciudades_por_pais&pais_id=${paisId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(ciudad => {
                                const option = document.createElement('option');
                                option.value = ciudad.id;
                                option.textContent = ciudad.nombre;
                                ciudadSelect.appendChild(option);
                            });
                            ciudadSelect.disabled = false;
                        });
                }
            });
        }
        
        if (paisSelect && provinciaSelect) {
            paisSelect.addEventListener('change', function() {
                const paisId = this.value;
                provinciaSelect.innerHTML = '<option value="">Seleccionar...</option>';
                provinciaSelect.disabled = !paisId;
                if (ciudadSelect && !ciudadSelect.closest('.d-none')) {
                    ciudadSelect.innerHTML = '<option value="">Seleccionar...</option>';
                    ciudadSelect.disabled = true;
                }
                
                if (paisId) {
                    fetch(`<?= BASE_URL ?>ajax/ubicaciones.php?action=provincias&pais_id=${paisId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(provincia => {
                                const option = document.createElement('option');
                                option.value = provincia.id;
                                option.textContent = provincia.nombre;
                                provinciaSelect.appendChild(option);
                            });
                            provinciaSelect.disabled = false;
                        });
                }
            });
        }
        
        if (provinciaSelect && ciudadSelect && ciudadSelect.closest('.d-none') === null) {
            provinciaSelect.addEventListener('change', function() {
                const provinciaId = this.value;
                ciudadSelect.innerHTML = '<option value="">Seleccionar...</option>';
                ciudadSelect.disabled = !provinciaId;
                
                if (provinciaId) {
                    fetch(`<?= BASE_URL ?>ajax/ubicaciones.php?action=ciudades&provincia_id=${provinciaId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(ciudad => {
                                const option = document.createElement('option');
                                option.value = ciudad.id;
                                option.textContent = ciudad.nombre;
                                ciudadSelect.appendChild(option);
                            });
                            ciudadSelect.disabled = false;
                        });
                }
            });
        }
    }
    
    document.addEventListener('DOMContentLoaded', initCascadeSelects);
    
    // Toggle sidebar
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        
        if (sidebar.style.transform === 'translateX(-100%)') {
            sidebar.style.transform = 'translateX(0)';
            mainContent.style.marginLeft = '16.666667%';
        } else {
            sidebar.style.transform = 'translateX(-100%)';
            mainContent.style.marginLeft = '0';
        }
    });
    </script>
</body>
</html>