    </div>
    
    <!-- Footer -->
    <footer class="text-center py-3 mt-4 border-top">
        <small class="text-muted">Calendario Cultural &copy; <?= date('Y') ?></small>
    </footer>
    
    <!-- Debug Panel -->
    <?php 
    $debugPanelPath = __DIR__ . '/../../debug-panel.php';
    if (file_exists($debugPanelPath)) {
        include $debugPanelPath;
    }
    ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/calendariocultural-admin.js"></script>
    <script src="<?= BASE_URL ?>assets/js/notifications.js"></script>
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
    
    // Additional admin functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.classList.remove('show');
                    setTimeout(() => alert.remove(), 150);
                }
            }, 5000);
        });
    });
    </script>
</body>
</html>