# Guía de Integración Frontend-Backend

## Calendario Cultural - Integración React + PHP API

### 🚀 Pasos para la Integración

#### 1. Configurar la Base de Datos

1. **Asegúrate de que XAMPP esté ejecutándose** (Apache + MySQL)

2. **Ejecutar el script de instalación:**
   ```
   http://localhost/calendario-cultural/install-database.php
   ```
   
   Este script:
   - Crea la base de datos `calendariocultural`
   - Ejecuta el schema completo
   - Inserta datos de prueba
   - Verifica la instalación

#### 2. Verificar la API

1. **Test de conectividad:**
   ```
   http://localhost/calendario-cultural/api/public/test-integration.php
   ```

2. **Health check:**
   ```
   http://localhost/calendario-cultural/api/public/index.php/health
   ```

3. **Endpoints principales:**
   - `GET /eventos` - Lista de eventos
   - `GET /eventos/destacados` - Eventos destacados
   - `GET /paises` - Lista de países
   - `GET /categorias-eventos` - Categorías de eventos

#### 3. Configurar el Frontend React

1. **Navegar a la carpeta React:**
   ```bash
   cd react
   ```

2. **Instalar dependencias:**
   ```bash
   npm install
   ```

3. **Verificar configuración de API:**
   - Archivo: `react/.env.local`
   - URL: `http://localhost/calendario-cultural/api`

4. **Ejecutar el frontend:**
   ```bash
   npm run dev
   ```

5. **Acceder al frontend:**
   ```
   http://localhost:3000
   ```

#### 4. Probar la Integración

1. **Página de pruebas:**
   ```
   http://localhost:3000/test-api
   ```

2. **Verificar en el navegador:**
   - Eventos destacados se cargan en la página principal
   - Selector de países funciona
   - Filtros en la página de eventos funcionan
   - Debug panel muestra estado de API (esquina inferior derecha)

### 🔧 Estructura de la API

#### Respuesta Estándar
```json
{
  "success": true,
  "message": "Mensaje descriptivo",
  "data": [...],
  "pagination": {
    "current_page": 1,
    "total_pages": 5,
    "total_items": 100,
    "items_per_page": 20
  }
}
```

#### Endpoints Principales

**Eventos:**
- `GET /eventos` - Lista paginada
- `GET /eventos/destacados` - Eventos destacados
- `GET /eventos/{id}` - Evento específico
- `GET /eventos/pais/{paisId}` - Eventos por país

**Geografía:**
- `GET /paises` - Lista de países
- `GET /paises/{id}/provincias` - Provincias de un país
- `GET /provincias/{id}/ciudades` - Ciudades de una provincia

**Categorías:**
- `GET /categorias-eventos` - Categorías de eventos

### 🐛 Solución de Problemas

#### Error de CORS
Si hay problemas de CORS, verificar:
- `api/cors.php` incluye `http://localhost:3000`
- Headers están configurados correctamente

#### Error de Base de Datos
- Verificar que MySQL esté ejecutándose
- Verificar credenciales en `api/config/database.php`
- Ejecutar nuevamente el script de instalación

#### Error 404 en API
- Verificar que Apache esté ejecutándose
- Verificar que el archivo `.htaccess` esté en `api/public/`
- Verificar que mod_rewrite esté habilitado

#### Frontend no muestra datos
- Verificar la URL de la API en `.env.local`
- Abrir DevTools y revisar errores en Console
- Usar el debug panel para verificar conectividad

### 📁 Archivos Clave

**Backend:**
- `api/public/index.php` - Router principal
- `api/src/Controllers/` - Controladores
- `api/config/database.php` - Configuración DB
- `api/cors.php` - Configuración CORS

**Frontend:**
- `react/lib/api.ts` - Cliente API
- `react/.env.local` - Variables de entorno
- `react/components/ApiDebug.tsx` - Debug panel
- `react/pages/test-api.tsx` - Página de pruebas

### ✅ Checklist de Verificación

- [ ] XAMPP ejecutándose (Apache + MySQL)
- [ ] Base de datos instalada correctamente
- [ ] API responde en `/health`
- [ ] Frontend ejecutándose en puerto 3000
- [ ] Eventos se muestran en página principal
- [ ] Selector de países funciona
- [ ] Debug panel muestra "Connected"
- [ ] Página de pruebas pasa todos los tests

### 🎯 Próximos Pasos

Una vez que la integración básica funcione:

1. **Optimizar rendimiento:**
   - Implementar cache en Redis
   - Optimizar consultas SQL
   - Lazy loading de imágenes

2. **Mejorar UX:**
   - Loading states más elaborados
   - Error handling mejorado
   - Infinite scroll para eventos

3. **Funcionalidades adicionales:**
   - Búsqueda avanzada
   - Filtros por fecha
   - Mapa interactivo
   - Sistema de favoritos

### 📞 Soporte

Si encuentras problemas:
1. Revisar logs de Apache/PHP
2. Verificar Console del navegador
3. Usar la página de test-api para diagnosticar
4. Verificar que todos los servicios estén ejecutándose