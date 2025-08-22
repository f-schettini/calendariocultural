<?php $title = 'Categorías de Eventos'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center">
    <h1>Categorías de Eventos</h1>
    <a href="<?= BASE_URL ?>?page=categorias-eventos&action=create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Nueva Categoría
    </a>
</div>

<div class="card mt-3">
    <div class="card-body">
        <!-- Controles -->
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Buscar categorías...">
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
                <div id="recordInfo" class="text-muted mt-2"></div>
            </div>
        </div>
        
        <!-- Tabla responsive -->
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="dataTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Color</th>
                        <th>Icono</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($categorias as $categoria): ?>
                    <tr class="<?= $categoria['categoria_padre_id'] ? 'table-light' : '' ?>">
                        <td><?= $categoria['id'] ?></td>
                        <td>
                            <?php if ($categoria['categoria_padre_id']): ?>
                                <span class="text-muted ms-3">└─</span> <?= htmlspecialchars($categoria['nombre']) ?>
                            <?php else: ?>
                                <strong><?= htmlspecialchars($categoria['nombre']) ?></strong>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge" style="background-color: <?= $categoria['color'] ?>; color: white;">
                                <?= $categoria['color'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($categoria['icono']): ?>
                                <i class="bi bi-<?= $categoria['icono'] ?>"></i>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $categoria['estado'] ? 'bg-success' : 'bg-danger' ?>">
                                <?= $categoria['estado'] ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($categoria['fecha_creacion'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= BASE_URL ?>?page=categorias-eventos&action=edit&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?page=categorias-eventos&action=delete&id=<?= $categoria['id'] ?>" 
                                   class="btn btn-outline-danger" title="Eliminar"
                                   onclick="return confirm('¿Está seguro de eliminar esta categoría?')">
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
class CategoriaTable {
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
        // Búsqueda
        document.getElementById('searchInput').addEventListener('input', (e) => {
            this.search(e.target.value);
        });
        
        // Límite por página
        document.getElementById('limitSelect').addEventListener('change', (e) => {
            this.limit = parseInt(e.target.value);
            this.currentPage = 1;
            this.updateDisplay();
        });
    }
    
    search(query) {
        const searchTerm = query.toLowerCase();
        
        if (!searchTerm) {
            this.filteredRows = [...this.allRows];
        } else {
            this.filteredRows = this.allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                const isParent = !row.classList.contains('table-light');
                const isChild = row.classList.contains('table-light');
                
                if (text.includes(searchTerm)) {
                    return true;
                }
                
                // Si es padre, incluir si algún hijo coincide
                if (isParent) {
                    const parentId = row.cells[0].textContent;
                    return this.allRows.some(childRow => {
                        if (childRow.classList.contains('table-light')) {
                            const childText = childRow.textContent.toLowerCase();
                            return childText.includes(searchTerm);
                        }
                        return false;
                    });
                }
                
                return false;
            });
        }
        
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
        
        // Mostrar mensaje si no hay resultados
        if (this.filteredRows.length === 0) {
            const tbody = document.getElementById('tableBody');
            const noResultsRow = document.createElement('tr');
            noResultsRow.innerHTML = `
                <td colspan="7" class="text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        No se encontraron categorías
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
        
        // Anterior
        if (this.currentPage > 1) {
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="categoriaTable.goToPage(${this.currentPage - 1})">Anterior</a></li>`;
        }
        
        // Páginas
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(totalPages, this.currentPage + 2); i++) {
            const active = i === this.currentPage ? 'active' : '';
            paginationList.innerHTML += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="categoriaTable.goToPage(${i})">${i}</a></li>`;
        }
        
        // Siguiente
        if (this.currentPage < totalPages) {
            paginationList.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="categoriaTable.goToPage(${this.currentPage + 1})">Siguiente</a></li>`;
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

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    window.categoriaTable = new CategoriaTable();
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>