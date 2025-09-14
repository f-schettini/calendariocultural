<?php $title = 'Noticias'; include __DIR__ . '/../layout/header.php'; ?>

<!-- Toolbar -->
<div class="kt-toolbar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="kt-toolbar-title">Noticias</h1>
            <div class="kt-breadcrumb">
                <a href="<?= BASE_URL ?>dashboard">Inicio</a> / Noticias
            </div>
        </div>
        <div>
            <a href="<?= BASE_URL ?>?page=noticias&action=create" class="btn btn-primary kt-btn">
                <i class="bi bi-plus-circle me-2"></i>Nueva Noticia
            </a>
        </div>
    </div>
</div>

<div class="kt-card">
    <div class="kt-card-header">
        <h3 class="kt-card-title">
            <i class="bi bi-newspaper me-2"></i>Lista de Noticias
            <span class="badge badge-secondary ms-2"><?= count($items) ?></span>
        </h3>
    </div>
    <div class="kt-card-body">
        <!-- Controles -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Buscar noticias...">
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
            <table class="table kt-table align-middle" id="dataTable">
                <thead>
                    <tr>
                        <th class="w-50px">
                            <input type="checkbox" class="form-check-input">
                        </th>
                        <th>Noticia</th>
                        <th>Categoría</th>
                        <th>Autor</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($items as $noticia): ?>
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input" value="<?= $noticia['id'] ?>">
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-3">
                                    <div class="symbol-label bg-light-primary">
                                        <i class="bi bi-newspaper text-primary fs-2"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold text-gray-800"><?= htmlspecialchars($noticia['titulo']) ?></div>
                                    <div class="text-muted fs-7">#<?= $noticia['id'] ?></div>
                                    <?php if ($noticia['destacado'] ?? false): ?>
                                        <span class="badge badge-warning badge-sm mt-1">
                                            <i class="bi bi-star-fill"></i> Destacado
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info"><?= htmlspecialchars($noticia['categoria_nombre'] ?? '-') ?></span>
                        </td>
                        <td>
                            <span class="badge badge-light"><?= htmlspecialchars($noticia['autor_nombre'] ?? $noticia['autor'] ?? '-') ?></span>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= $noticia['fecha_publicacion'] ? date('d/m/Y', strtotime($noticia['fecha_publicacion'])) : date('d/m/Y') ?></div>
                            <div class="text-muted fs-7"><?= $noticia['fecha_publicacion'] ? date('H:i', strtotime($noticia['fecha_publicacion'])) : date('H:i') ?></div>
                        </td>
                        <td>
                            <span class="kt-badge <?= ($noticia['estado'] ?? 1) ? 'kt-badge-success' : 'kt-badge-danger' ?>">
                                <?= ($noticia['estado'] ?? 1) ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=noticias&action=edit&id=<?= $noticia['id'] ?>" 
                                   class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=noticias&action=delete&id=<?= $noticia['id'] ?>" 
                                   class="btn btn-light btn-sm text-danger" data-bs-toggle="tooltip" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar esta noticia?')">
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
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted fs-7" id="paginationInfo"></div>
            <nav id="pagination">
                <ul class="pagination pagination-sm" id="paginationList">
                    <!-- Paginación generada por JS -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
class NoticiaTable {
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
                        No se encontraron noticias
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
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="noticiaTable.goToPage(${this.currentPage - 1})">Anterior</a></li>`;
        }
        
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(totalPages, this.currentPage + 2); i++) {
            const active = i === this.currentPage ? 'active' : '';
            paginationList.innerHTML += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="noticiaTable.goToPage(${i})">${i}</a></li>`;
        }
        
        if (this.currentPage < totalPages) {
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="noticiaTable.goToPage(${this.currentPage + 1})">Siguiente</a></li>`;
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
    window.noticiaTable = new NoticiaTable();
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>