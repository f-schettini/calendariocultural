import axios from 'axios';
import CONFIG from './config';

const API_BASE_URL = CONFIG.apiUrl;

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
  timeout: 10000,
});

// Interceptor para manejar errores
api.interceptors.response.use(
  (response) => response,
  (error) => {
    console.error('API Error:', error.response?.data || error.message);
    return Promise.reject(error);
  }
);

export interface Evento {
  id: number;
  titulo: string;
  resumen: string;
  descripcion: string;
  fecha_inicio: string;
  fecha_fin: string;
  precio: number;
  destacado: boolean;
  categoria_nombre: string;
  categoria_color: string;
  ciudad_nombre: string;
  pais_nombre: string;
  centro_cultural_nombre?: string;
  organizador_nombre?: string;
  imagen_principal?: string;
}

export interface Pais {
  id: number;
  nombre: string;
  codigo_iso: string;
}

export interface CategoriaEvento {
  id: number;
  nombre: string;
  color: string;
  icono: string;
}

// API Functions
export const getEventosDestacados = async (paisId?: number): Promise<Evento[]> => {
  try {
    const params = paisId ? { pais_id: paisId, destacado: 1 } : { destacado: 1 };
    const response = await api.get('/eventos/destacados', { params });
    return response.data.data || [];
  } catch (error) {
    console.error('Error fetching featured events:', error);
    return [];
  }
};

export const getEventosPorPais = async (paisId: number): Promise<Evento[]> => {
  try {
    const response = await api.get(`/eventos/pais/${paisId}`);
    return response.data.data || [];
  } catch (error) {
    console.error('Error fetching events by country:', error);
    return [];
  }
};

export const getEventos = async (params?: any): Promise<Evento[]> => {
  try {
    const response = await api.get('/eventos', { params });
    return response.data.data || [];
  } catch (error) {
    console.error('Error fetching events:', error);
    return [];
  }
};

export const getEvento = async (id: number): Promise<Evento | null> => {
  try {
    const response = await api.get(`/eventos/${id}`);
    return response.data.data;
  } catch (error) {
    console.error('Error fetching event:', error);
    return null;
  }
};

export const getPaises = async (): Promise<Pais[]> => {
  try {
    const response = await api.get('/paises');
    return response.data.data || [];
  } catch (error) {
    console.error('Error fetching countries:', error);
    return [];
  }
};

export const getCategorias = async (): Promise<CategoriaEvento[]> => {
  try {
    const response = await api.get('/categorias-eventos');
    return response.data.data || [];
  } catch (error) {
    console.error('Error fetching categories:', error);
    return [];
  }
};

// Función de prueba de conectividad
export const testConnection = async (): Promise<boolean> => {
  try {
    const response = await api.get('/health');
    return response.status === 200;
  } catch (error) {
    console.error('API connection test failed:', error);
    return false;
  }
};

export { API_BASE_URL, CONFIG };
export default api;