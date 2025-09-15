class TableSearch {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        this.tbody = this.table.querySelector('tbody');
        this.allRows = Array.from(this.tbody.querySelectorAll('tr'));
        this.filteredRows = [...this.allRows];
        this.currentPage = 1;
        this.limit = options.limit || 10;
        this.searchInput = options.searchInput || 'searchInput';
        this.limitSelect = options.limitSelect || 'limitSelect';
        this.recordInfo = options.recordInfo || 'recordInfo';
        this.totalCount = options.totalCount || 'totalCount';
        this.paginationList = options.paginationList || 'paginationList';
        
        this.init();
    }
    
    init() {
        this.createControls();
        this.bindEvents();
        this.updateDisplay();
    }
    
    createControls() {
        const controlsHtml = `
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="${this.searchInput}" class="form-control" placeholder="Buscar...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="${this.limitSelect}" class="form-select">
                        <option value="10" selected>10 por página</option>
                        <option value="25">25 por página</option>
                        <option value="50">50 por página</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div id="${this.recordInfo}" class="text-muted"></div>
            </div>
        `;
        
        const paginationHtml = `
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <ul class="pagination" id="${this.paginationList}">
                    </ul>
                </nav>
            </div>
        `;
        
        this.table.parentNode.insertAdjacentHTML('afterbegin', controlsHtml);
        this.table.parentNode.insertAdjacentHTML('beforeend', paginationHtml);
    }
    
    bindEvents() {
        document.getElementById(this.searchInput).addEventListener('input', (e) => {
            this.search(e.target.value);
        });
        
        document.getElementById(this.limitSelect).addEventListener('change', (e) => {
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
        const existingNoResults = document.getElementById('noResultsRow');
        if (existingNoResults) {
            existingNoResults.remove();
        }
    }
    
    showCurrentPageRows() {
        const start = (this.currentPage - 1) * this.limit;
        const end = start + this.limit;
        
        this.filteredRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });
        
        if (this.filteredRows.length === 0) {
            const noResultsRow = document.createElement('tr');
            noResultsRow.innerHTML = `
                <td colspan="100%" class="text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        No se encontraron registros
                    </div>
                </td>
            `;
            noResultsRow.id = 'noResultsRow';
            this.tbody.appendChild(noResultsRow);
        }
    }
    
    updatePagination() {
        const totalPages = Math.ceil(this.filteredRows.length / this.limit);
        const pagination = document.getElementById(this.paginationList);
        
        if (totalPages <= 1) {
            pagination.innerHTML = '';
            return;
        }
        
        let html = '';
        
        if (this.currentPage > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.tableSearch.goToPage(${this.currentPage - 1})">Anterior</a></li>`;
        }
        
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(totalPages, this.currentPage + 2); i++) {
            const active = i === this.currentPage ? 'active' : '';
            html += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="window.tableSearch.goToPage(${i})">${i}</a></li>`;
        }
        
        if (this.currentPage < totalPages) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="window.tableSearch.goToPage(${this.currentPage + 1})">Siguiente</a></li>`;
        }
        
        pagination.innerHTML = html;
    }
    
    updateInfo() {
        const info = document.getElementById(this.recordInfo);
        const totalCount = document.getElementById(this.totalCount);
        const start = (this.currentPage - 1) * this.limit + 1;
        const end = Math.min(this.currentPage * this.limit, this.filteredRows.length);
        
        info.innerHTML = `<small>Mostrando ${start}-${end} de ${this.filteredRows.length} registros</small>`;
        
        if (totalCount) {
            totalCount.textContent = this.filteredRows.length;
        }
    }
    
    goToPage(page) {
        this.currentPage = page;
        this.updateDisplay();
    }
}

// Función global para inicializar
function initTableSearch(tableId, options = {}) {
    window.tableSearch = new TableSearch(tableId, options);
}