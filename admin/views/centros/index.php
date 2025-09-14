<?php $title = 'Centros Culturales'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Centros Culturales</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Centros Culturales
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=centros&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Centro
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-building me-2"></i>Lista de Centros
            <span class="badge badge-secondary ms-2"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <!-- Controles -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Buscar centros...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="limitSelect" class="form-select">
                    <option value="5">5 por página</option>
                    <option value="10" selected>10 por página</option>
                    <option value="25">25 por página</option>
                    <option value="50">50 por página</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select">
                    <option>Todos los estados</option>
                    <option>Activos</option>
                    <option>Inactivos</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-light w-100">
                    <i class="bi bi-funnel"></i> Filtros
                </button>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div id="recordInfo" class="text-muted"></div>
            <div class="btn-group btn-group-sm">
                <button class="btn btn-light" data-bs-toggle="tooltip" title="Exportar Excel">
                    <i class="bi bi-file-earmark-excel"></i>
                </button>
                <button class="btn btn-light" data-bs-toggle="tooltip" title="Exportar PDF">
                    <i class="bi bi-file-earmark-pdf"></i>
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Estado</th>
                        <th>Destacado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $centro): ?>
                    <tr>
                        <td><?= $centro['id'] ?></td>
                        <td><?= htmlspecialchars($centro['nombre']) ?></td>
                        <td><?= htmlspecialchars($centro['tipo_centro_nombre'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($centro['ciudad_nombre'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($centro['pais_nombre'] ?? '-') ?></td>
                        <td>
                            <span class="badge <?= $centro['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $centro['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($centro['destacado']): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=centros&action=edit&id=<?= $centro['id'] ?>" 
                                   class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=centros&action=delete&id=<?= $centro['id'] ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirm('¿Está seguro de eliminar este centro?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Paginación -->
        <nav id="pagination" class="mt-3">
            <ul class="pagination justify-content-center" id="paginationList">
                <!-- Paginación generada por JS -->
            </ul>
        </nav>
    </div>
</div>

<script>
class CentroTable {
    constructor() {
        this.allRows = Array.from(document.querySelectorAll('#tableBody tr'));
        this.filteredRows = [...this.allRows];
        this.currentPage = 1;
        this.limit = 10;
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.updateDisplay();
    }
    
    bindEvents() {
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.search(e.target.value);
        });
        
        document.getElementById('limitSelect').addEventListener('change', (e) => {
            this.limit = parseInt(e.target.value);
            this.currentPage = 1;
            this.updateDisplay();
        });
    }
    
    search(query) {
        const searchTerm = query.toLowerCase();
        
        this.filteredRows = this.allRows.filter(row => {
            const text = row.textContent.toLowerCase();
            return text.includes(searchTerm);
        });
        
        this.currentPage = 1;
        this.updateDisplay();
    }
    
    updateDisplay() {
        this.hideAllRows();
        this.showCurrentPageRows();
        this.updatePagination();
        this.updateInfo();
    }
    
    hideAllRows() {
        this.allRows.forEach(row => row.style.display = 'none');
    }
    
    showCurrentPageRows() {
        const start = (this.currentPage - 1) * this.limit;
        const end = start + this.limit;
        
        this.filteredRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });
        
        if (this.filteredRows.length === 0) {
            const tbody = document.getElementById('tableBody');
            const noResultsRow = document.createElement('tr');
            noResultsRow.innerHTML = `
                <td colspan="8" class="text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        No se encontraron centros
                    </div>
                </td>
            `;
            noResultsRow.id = 'noResultsRow';
            tbody.appendChild(noResultsRow);
        } else {
            const existingNoResults = document.getElementById('noResultsRow');
            if (existingNoResults) {
                existingNoResults.remove();
            }
        }
    }
    
    updatePagination() {
        const totalPages = Math.ceil(this.filteredRows.length / this.limit);
        const paginationList = document.getElementById('paginationList');
        paginationList.innerHTML = '';
        
        if (totalPages <= 1) return;
        
        if (this.currentPage > 1) {
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="centroTable.goToPage(${this.currentPage - 1})">Anterior</a></li>`;
        }
        
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(totalPages, this.currentPage + 2); i++) {
            const active = i === this.currentPage ? 'active' : '';
            paginationList.innerHTML += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="centroTable.goToPage(${i})">${i}</a></li>`;
        }
        
        if (this.currentPage < totalPages) {
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="centroTable.goToPage(${this.currentPage + 1})">Siguiente</a></li>`;
        }
    }
    
    updateInfo() {
        const infoElement = document.getElementById('recordInfo');
        const total = this.filteredRows.length;
        
        if (total === 0) {
            infoElement.innerHTML = '<small class="text-muted">No hay registros</small>';
            return;
        }
        
        const start = (this.currentPage - 1) * this.limit + 1;
        const end = Math.min(this.currentPage * this.limit, total);
        
        infoElement.innerHTML = `
            <small class="text-muted">
                Mostrando <strong>${start}-${end}</strong> de <strong>${total}</strong> registros
            </small>
        `;
    }
    
    goToPage(page) {
        this.currentPage = page;
        this.updateDisplay();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    window.centroTable = new CentroTable();
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>