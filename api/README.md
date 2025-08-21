# Calendario Cultural - API REST

API REST completa para la gestión de eventos culturales desarrollada en PHP 8+ con MySQL 8.0.

## Características

- **Arquitectura MVC** con PHP 8+
- **Autenticación JWT** con refresh tokens
- **Base de datos MySQL 8.0** con relaciones complejas
- **Sistema de roles y permisos** granular
- **API REST** con endpoints documentados
- **Validaciones** completas de datos
- **Logs de actividad** del sistema
- **Paginación** en todos los listados
- **Búsqueda** por texto en eventos y noticias
- **Filtros** combinados por ubicación y categoría

## Instalación

### 1. Configurar Base de Datos

```bash
# Ejecutar el schema de la base de datos
mysql -u root -p < database/schema.sql

# Insertar datos de prueba
mysql -u root -p < database/seeders.sql
```

### 2. Configurar Servidor Web

Asegurar que el servidor web apunte al directorio `public/` como document root.

### 3. Configurar Permisos

```bash
# Crear directorio de uploads
mkdir uploads
chmod 755 uploads

# Crear directorio de logs
mkdir logs
chmod 755 logs
```

## Endpoints de la API

### Autenticación

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| POST | `/calendario-cultural/api/auth/login` | Iniciar sesión |
| POST | `/calendario-cultural/api/auth/logout` | Cerrar sesión |
| POST | `/calendario-cultural/api/auth/refresh` | Renovar token |
| GET | `/calendario-cultural/api/auth/me` | Información del usuario |

### Eventos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendario-cultural/api/eventos` | Listar todos los eventos |
| GET | `/calendario-cultural/api/eventos/destacados` | Eventos destacados |
| GET | `/calendario-cultural/api/eventos/search?q=término` | Buscar eventos |
| GET | `/calendario-cultural/api/eventos/ciudad/{id}` | Eventos por ciudad |
| GET | `/calendario-cultural/api/eventos/pais/{id}` | Eventos por país |
| GET | `/calendario-cultural/api/eventos/{id}` | Detalle de evento |
| POST | `/calendario-cultural/api/eventos` | Crear evento |
| PUT | `/calendario-cultural/api/eventos/{id}` | Actualizar evento |
| DELETE | `/calendario-cultural/api/eventos/{id}` | Eliminar evento |

### Noticias

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendario-cultural/api/noticias` | Listar noticias |
| GET | `/calendario-cultural/api/noticias/destacadas` | Noticias destacadas |
| GET | `/calendario-cultural/api/noticias/{id}` | Detalle de noticia |
| POST | `/calendario-cultural/api/noticias` | Crear noticia |
| PUT | `/calendario-cultural/api/noticias/{id}` | Actualizar noticia |
| DELETE | `/calendario-cultural/api/noticias/{id}` | Eliminar noticia |

### Geografía

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendario-cultural/api/paises` | Listar países |
| GET | `/calendario-cultural/api/provincias/{pais_id}` | Provincias por país |
| GET | `/calendario-cultural/api/ciudades/{provincia_id}` | Ciudades por provincia |

### Categorías

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendario-cultural/api/categorias-eventos` | Categorías de eventos |
| GET | `/calendario-cultural/api/categorias-noticias` | Categorías de noticias |

## Estructura de Respuesta

```json
{
  "success": true,
  "data": {},
  "message": "Operación exitosa",
  "pagination": {
    "current_page": 1,
    "total_pages": 10,
    "total_items": 100,
    "items_per_page": 20
  }
}
```

## Autenticación

### Login

```bash
curl -X POST http://localhost/calendario-cultural/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@calendariocultural.org",
    "clave": "password"
  }'
```

### Usar Token

```bash
curl -X GET http://localhost/calendario-cultural/api/eventos \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN"
```

## Roles y Permisos

### Super Admin
- Todos los permisos del sistema
- Gestión de usuarios

### Admin
- CRUD completo de contenido
- Sin gestión de usuarios

### Editor
- Crear, leer y actualizar contenido
- Sin eliminar ni gestionar usuarios

### Viewer
- Solo lectura

## Configuración

Editar `config/config.php` para personalizar:

- Clave secreta JWT
- Configuración de base de datos
- Límites de archivos
- Configuración CORS

## Seguridad

- Tokens JWT con expiración
- Validación de datos de entrada
- Sanitización de strings
- Headers de seguridad
- Protección contra inyección SQL

## Documentación Swagger

La API incluye documentación interactiva con Swagger UI:

```
http://localhost/calendario-cultural/api/public/swagger-ui.html
```

O accede directamente:
```
http://localhost/calendario-cultural/api/docs
```

## Redis Cache

### Activar en SiteGround
1. cPanel > Redis > Activar
2. cPanel > Select PHP Version > Extensions > redis
3. Verificar: `/api/cache/status`

### Endpoints de Cache
| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/cache/status` | Estado del cache |
| POST | `/api/cache/flush` | Limpiar cache |

### Datos Cacheados
- **Países/Provincias/Ciudades**: 1 hora
- **Noticias destacadas**: 5 minutos  
- **Centros culturales destacados**: 30 minutos

## Health Check

```bash
curl http://localhost/calendario-cultural/api/health
```

Verifica:
- Estado de la API
- Conexión a base de datos
- Permisos de directorios