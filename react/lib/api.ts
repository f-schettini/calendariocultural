import axios from 'axios';

const API_BASE_URL = process.env.API_BASE_URL || 'http://localhost/calendario-cultural/api';

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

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
  const params = paisId ? { pais_id: paisId, destacado: 1 } : { destacado: 1 };
  const response = await api.get('/eventos', { params });
  return response.data.data || [];
};

export const getEventosPorPais = async (paisId: number): Promise<Evento[]> => {
  const response = await api.get('/eventos', { 
    params: { 
      pais_id: paisId,
      fecha_desde: new Date().toISOString().split('T')[0]
    } 
  });
  return response.data.data || [];
};

export const getEvento = async (id: number): Promise<Evento> => {
  const response = await api.get(`/eventos/${id}`);
  return response.data.data;
};

export const getPaises = async (): Promise<Pais[]> => {
  const response = await api.get('/paises');
  return response.data.data || [];
};

export const getCategorias = async (): Promise<CategoriaEvento[]> => {
  const response = await api.get('/categorias-eventos');
  return response.data.data || [];
};

export default api;