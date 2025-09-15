<?php $title = 'Países'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Países</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Países
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=paises&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nuevo País
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-globe me-2"></i>Lista de Países
            <span class="badge badge-secondary ms-2" id="totalCount"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <!-- Controles -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Buscar países...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="limitSelect" class="form-select">
                    <option value="10" selected>10 por página</option>
                    <option value="25">25 por página</option>
                    <option value="50">50 por página</option>
                </select>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div id="recordInfo" class="text-muted"></div>
        </div>
        
        <div class="table-responsive">
            <table class="table kt-table align-middle">
                <thead>
                    <tr>
                        <th>País</th>
                        <th>Código ISO</th>
                        <th>Fecha Creación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $pais): ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-gray-800"><?= htmlspecialchars($pais['nombre']) ?></div>
                            <div class="text-muted fs-7">#<?= $pais['id'] ?></div>
                        </td>
                        <td><?= htmlspecialchars($pais['codigo_iso'] ?? '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($pais['fecha_creacion'])) ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=paises&action=edit&id=<?= $pais['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=paises&action=delete&id=<?= $pais['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar este país?')">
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
        <div class="d-flex justify-content-center mt-4">
            <nav id="pagination">
                <ul class="pagination" id="paginationList">
                    <!-- Paginación generada por JS -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
class PaisTable {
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
                <td colspan="4" class="text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        No se encontraron países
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
    
    renderPagination(data) {
        const pagination = document.getElementById('paginationList');
        if (data.pages <= 1) {
            pagination.innerHTML = '';
            return;
        }
        
        let html = '';
        
        if (this.currentPage > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="paisTable.goToPage(${this.currentPage - 1})">Anterior</a></li>`;
        }
        
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(data.pages, this.currentPage + 2); i++) {
            const active = i === this.currentPage ? 'active' : '';
            html += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="paisTable.goToPage(${i})">${i}</a></li>`;
        }
        
        if (this.currentPage < data.pages) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="paisTable.goToPage(${this.currentPage + 1})">Siguiente</a></li>`;
        }
        
        pagination.innerHTML = html;
    }
    
    updateInfo(data) {
        const info = document.getElementById('recordInfo');
        const totalCount = document.getElementById('totalCount');
        const start = (this.currentPage - 1) * this.limit + 1;
        const end = Math.min(this.currentPage * this.limit, data.total);
        info.innerHTML = `<small>Mostrando ${start}-${end} de ${data.total} registros</small>`;
        totalCount.textContent = data.total;
    }
    
    goToPage(page) {
        this.currentPage = page;
        this.loadData();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    window.paisTable = new PaisTable();
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>