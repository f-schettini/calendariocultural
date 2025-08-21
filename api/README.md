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
| POST | `/calendariocultural/api/auth/login` | Iniciar sesión |
| POST | `/calendariocultural/api/auth/logout` | Cerrar sesión |
| POST | `/calendariocultural/api/auth/refresh` | Renovar token |
| GET | `/calendariocultural/api/auth/me` | Información del usuario |

### Eventos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendariocultural/api/eventos` | Listar todos los eventos |
| GET | `/calendariocultural/api/eventos/destacados` | Eventos destacados |
| GET | `/calendariocultural/api/eventos/search?q=término` | Buscar eventos |
| GET | `/calendariocultural/api/eventos/ciudad/{id}` | Eventos por ciudad |
| GET | `/calendariocultural/api/eventos/pais/{id}` | Eventos por país |
| GET | `/calendariocultural/api/eventos/{id}` | Detalle de evento |
| POST | `/calendariocultural/api/eventos` | Crear evento |
| PUT | `/calendariocultural/api/eventos/{id}` | Actualizar evento |
| DELETE | `/calendariocultural/api/eventos/{id}` | Eliminar evento |

### Noticias

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendariocultural/api/noticias` | Listar noticias |
| GET | `/calendariocultural/api/noticias/destacadas` | Noticias destacadas |
| GET | `/calendariocultural/api/noticias/{id}` | Detalle de noticia |
| POST | `/calendariocultural/api/noticias` | Crear noticia |
| PUT | `/calendariocultural/api/noticias/{id}` | Actualizar noticia |
| DELETE | `/calendariocultural/api/noticias/{id}` | Eliminar noticia |

### Geografía

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendariocultural/api/paises` | Listar países |
| GET | `/calendariocultural/api/provincias/{pais_id}` | Provincias por país |
| GET | `/calendariocultural/api/ciudades/{provincia_id}` | Ciudades por provincia |

### Categorías

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/calendariocultural/api/categorias-eventos` | Categorías de eventos |
| GET | `/calendariocultural/api/categorias-noticias` | Categorías de noticias |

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
curl -X POST http://localhost/calendariocultural/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@calendariocultural.org",
    "clave": "password"
  }'
```

### Usar Token

```bash
curl -X GET http://localhost/calendariocultural/api/eventos \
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
http://localhost/calendariocultural/api/public/swagger-ui.html
```

O accede directamente:
```
http://localhost/calendariocultural/api/docs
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
curl http://localhost/calendariocultural/api/health
```

Verifica:
- Estado de la API
- Conexión a base de datos
- Permisos de directorios