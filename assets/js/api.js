// API Client para Calendario Cultural

class CalendarioAPI {
    constructor() {
        this.baseURL = APP_CONFIG.apiUrl;
    }

    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        
        try {
            const response = await fetch(url, {
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                ...options
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // Eventos
    async getEventos(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/eventos${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getEventosDestacados(limit = 12) {
        return this.request(`/eventos/destacados?limit=${limit}`);
    }

    async getEventosPorPais(paisId, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/eventos/pais/${paisId}${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getEventosPorCiudad(ciudadId, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/eventos/ciudad/${ciudadId}${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async buscarEventos(query, params = {}) {
        const allParams = { q: query, ...params };
        const queryString = new URLSearchParams(allParams).toString();
        return this.request(`/eventos/search?${queryString}`);
    }

    async getEventoPorId(id) {
        return this.request(`/eventos/${id}`);
    }

    async getEventoPorSlug(slug) {
        return this.request(`/eventos/slug/${slug}`);
    }

    // Geografía
    async getPaises() {
        return this.request('/paises');
    }

    async getProvincias(paisId) {
        return this.request(`/paises/${paisId}/provincias`);
    }

    async getCiudades(provinciaId) {
        return this.request(`/provincias/${provinciaId}/ciudades`);
    }

    // Categorías
    async getCategoriasEventos() {
        return this.request('/categorias-eventos');
    }

    // Centros Culturales
    async getCentrosCulturales(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/centros-culturales${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getCentrosCulturalesDestacados(limit = 10) {
        return this.request(`/centros-culturales/destacados?limit=${limit}`);
    }

    async getCentrosCulturalesPorPais(paisId, params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/centros-culturales/pais/${paisId}${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getTiposCentrosCulturales() {
        return this.request('/tipos-centros-culturales');
    }

    async buscarCentrosCulturales(query, params = {}) {
        const allParams = { q: query, ...params };
        const queryString = new URLSearchParams(allParams).toString();
        return this.request(`/centros-culturales/search?${queryString}`);
    }

    // Noticias
    async getNoticias(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        const endpoint = `/noticias${queryString ? '?' + queryString : ''}`;
        return this.request(endpoint);
    }

    async getNoticiasDestacadas(limit = 5) {
        return this.request(`/noticias/destacadas?limit=${limit}`);
    }

    async buscarNoticias(query, params = {}) {
        const allParams = { q: query, ...params };
        const queryString = new URLSearchParams(allParams).toString();
        return this.request(`/noticias/search?${queryString}`);
    }

    // Health check
    async healthCheck() {
        return this.request('/health');
    }
}

// Instancia global del API
window.calendarioAPI = new CalendarioAPI();