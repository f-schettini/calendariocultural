// Noticias - Frontend
document.addEventListener('DOMContentLoaded', () => {
    // Mock data
    const mockNoticias = [
        {
            id: 1,
            titulo: 'Festival Internacional de Arte Contemporáneo 2024',
            resumen: 'El festival más importante de arte contemporáneo de la región llega con propuestas innovadoras de artistas nacionales e internacionales.',
            fecha_publicacion: '2024-01-15',
            autor: 'María García',
            imagen_destacada: null
        },
        {
            id: 2,
            titulo: 'Nueva Biblioteca Municipal Inaugurada en el Centro Histórico',
            resumen: 'La nueva biblioteca cuenta con tecnología de última generación, espacios modernos y una colección de más de 50,000 volúmenes.',
            fecha_publicacion: '2024-01-10',
            autor: 'Carlos Mendoza',
            imagen_destacada: null
        },
        {
            id: 3,
            titulo: 'Exposición de Fotografía Documental Abre sus Puertas',
            resumen: 'Una muestra que retrata la diversidad cultural del país a través de la lente de reconocidos fotógrafos locales.',
            fecha_publicacion: '2024-01-08',
            autor: 'Ana Rodríguez',
            imagen_destacada: null
        },
        {
            id: 4,
            titulo: 'Teatro Nacional Presenta Nueva Temporada de Obras Clásicas',
            resumen: 'Una selección de las mejores obras del teatro universal adaptadas por directores nacionales.',
            fecha_publicacion: '2024-01-05',
            autor: 'Luis Herrera',
            imagen_destacada: null
        }
    ];

    // Initialize page
    loadNoticias();
    initializeFilters();

    function loadNoticias() {
        const container = document.getElementById('noticiasContainer');
        const loading = document.getElementById('loading');
        
        console.log('loadNoticias called, container:', container, 'loading:', loading);
        
        // Show loading
        if (loading) {
            loading.style.display = 'block';
        }
        if (container) {
            container.style.display = 'none';
        }
        
        // Simulate loading delay
        setTimeout(() => {
            try {
                if (container) {
                    container.innerHTML = mockNoticias.map(noticia => createNoticiaCard(noticia)).join('');
                    updateCounts(mockNoticias.length);
                    container.style.display = 'block';
                    console.log('Noticias loaded successfully');
                }
                
                if (loading) {
                    loading.style.display = 'none';
                }
            } catch (error) {
                console.error('Error loading noticias:', error);
                if (loading) loading.style.display = 'none';
                if (container) {
                    container.style.display = 'block';
                    container.innerHTML = '<div class="col-12"><div class="alert alert-warning">Error al cargar las noticias</div></div>';
                }
            }
        }, 500);
    }

    function createNoticiaCard(noticia) {
        const fecha = new Date(noticia.fecha_publicacion);
        const fechaFormateada = fecha.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        const imagenUrl = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMDA3YmZmIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNiIgZmlsbD0iI2ZmZmZmZiIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vdGljaWE8L3RleHQ+PC9zdmc+';

        return `
            <article class="blog_post">
                <div class="post_info clearfix">
                    <div class="post-left">
                        <ul>
                            <li><i class="bi bi-calendar"></i>${fechaFormateada}</li>
                            <li><i class="bi bi-person"></i>Por ${noticia.autor}</li>
                        </ul>
                    </div>
                </div>
                <h2>${noticia.titulo}</h2>
                <div class="post_content">
                    <div class="img_container">
                        <img src="${imagenUrl}" alt="${noticia.titulo}" class="img-fluid">
                    </div>
                    <p>${noticia.resumen}</p>
                    <p><a href="#" class="btn_1 outline" onclick="showNoticiaDetail(${noticia.id})">Leer más</a></p>
                </div>
            </article>
        `;
    }

    function updateCounts(count) {
        const noticiasCount = document.getElementById('noticiasCount');
        if (noticiasCount) {
            noticiasCount.textContent = count;
        }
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

        // Date filter
        const fechaFiltro = document.getElementById('fechaFiltro');
        if (fechaFiltro) {
            const today = new Date();
            fechaFiltro.value = today.toISOString().split('T')[0];
        }

        // Search functionality
        const btnBuscar = document.getElementById('searchBtn');
        const buscarInput = document.getElementById('searchInput');
        
        if (btnBuscar) {
            btnBuscar.addEventListener('click', performSearch);
        }
        
        if (buscarInput) {
            buscarInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });
        }
    }

    function performSearch() {
        const buscarInput = document.getElementById('searchInput');
        const searchTerm = buscarInput ? buscarInput.value.trim().toLowerCase() : '';
        
        let filteredNoticias = mockNoticias;
        
        if (searchTerm) {
            filteredNoticias = mockNoticias.filter(noticia => 
                noticia.titulo.toLowerCase().includes(searchTerm) ||
                noticia.resumen.toLowerCase().includes(searchTerm)
            );
        }
        
        const container = document.getElementById('noticiasContainer');
        if (container) {
            container.innerHTML = filteredNoticias.map(noticia => createNoticiaCard(noticia)).join('');
            updateCounts(filteredNoticias.length);
        }
    }

    function truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }

    // Global function
    window.showNoticiaDetail = function(noticiaId) {
        console.log('Mostrar detalle de la noticia:', noticiaId);
        alert('Funcionalidad de detalle en desarrollo');
    };
});