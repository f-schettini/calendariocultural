# Configuración de Redis para Calendario Cultural API

## Instalación de Redis en Windows

### Opción 1: Redis para Windows (Recomendado)
1. Descargar Redis desde: https://github.com/microsoftarchive/redis/releases
2. Instalar Redis-x64-3.0.504.msi
3. Redis se ejecutará automáticamente como servicio

### Opción 2: Docker
```bash
docker run -d -p 6379:6379 --name redis redis:alpine
```

### Opción 3: WSL2 + Ubuntu
```bash
sudo apt update
sudo apt install redis-server
sudo service redis-server start
```

## Instalación de extensión PHP Redis

### Para XAMPP:
1. Descargar php_redis.dll desde: https://pecl.php.net/package/redis
2. Copiar a `C:\xampp\php\ext\`
3. Editar `C:\xampp\php\php.ini` y agregar:
   ```
   extension=redis
   ```
4. Reiniciar Apache

## Verificación

### Verificar Redis:
```bash
redis-cli ping
# Debe responder: PONG
```

### Verificar extensión PHP:
```bash
php -m | grep redis
```

### Verificar en la API:
```bash
curl http://localhost/calendario-cultural/api/public/cache/status
```

## Configuración

Las configuraciones están en `/api/config/config.php`:
- `REDIS_HOST`: 127.0.0.1
- `REDIS_PORT`: 6379
- `REDIS_PASSWORD`: (vacío por defecto)

## Endpoints de Cache

- `GET /cache/status` - Estado del cache
- `POST /cache/flush` - Limpiar todo el cache

## TTL (Time To Live)

- `CACHE_TTL_SHORT`: 5 minutos (noticias)
- `CACHE_TTL_MEDIUM`: 30 minutos (centros culturales)
- `CACHE_TTL_LONG`: 1 hora (datos geográficos)

## Datos Cacheados

- **Países**: Cache permanente (1 hora)
- **Provincias**: Por país (1 hora)
- **Ciudades**: Por provincia (1 hora)
- **Noticias destacadas**: 5 minutos
- **Centros culturales destacados**: 30 minutos