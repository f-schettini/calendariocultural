# Activar Redis Cache en SiteGround

## Paso 1: Activar Redis en cPanel

1. **Accede a tu cPanel de SiteGround**
2. **Busca "Redis"** en el buscador o ve a la sección "Software"
3. **Haz clic en "Redis"**
4. **Activa Redis** para tu dominio
5. **Anota los datos de conexión** que aparecen:
   - Host: generalmente `127.0.0.1` o `localhost`
   - Puerto: generalmente `6379`
   - Password: (si se proporciona)

## Paso 2: Verificar extensión PHP Redis

1. En cPanel, ve a **"Select PHP Version"**
2. Haz clic en **"Extensions"**
3. **Activa la extensión "redis"** si no está activada
4. **Guarda los cambios**

## Paso 3: Actualizar configuración de la API

Edita el archivo `/api/config/config.php`:

```php
// Configuración de Redis para SiteGround
define('REDIS_HOST', '127.0.0.1'); // O el host que te proporcione SiteGround
define('REDIS_PORT', 6379);         // O el puerto que te proporcione SiteGround
define('REDIS_PASSWORD', '');       // Contraseña si la hay
```

## Paso 4: Verificar funcionamiento

Accede a tu API:
```
https://tudominio.com/api/cache/status
```

Deberías ver:
```json
{
  "success": true,
  "message": "Estado del cache",
  "data": {
    "redis_available": true,
    "cache_enabled": true
  }
}
```

## Paso 5: Limpiar cache (opcional)

Para limpiar el cache:
```
POST https://tudominio.com/api/cache/flush
```

## Notas importantes para SiteGround:

1. **Redis está disponible** en planes GoGeek y superiores
2. **La extensión PHP Redis** debe estar activada en tu versión de PHP
3. **Los datos de conexión** pueden variar según tu configuración
4. **Contacta soporte** si Redis no aparece en tu cPanel

## Verificación adicional

Puedes crear un archivo PHP temporal para verificar:

```php
<?php
// test-redis.php
if (extension_loaded('redis')) {
    try {
        $redis = new Redis();
        $redis->connect('127.0.0.1', 6379);
        echo "Redis conectado exitosamente";
        $redis->set('test', 'funcionando');
        echo " - Test: " . $redis->get('test');
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Extensión Redis no disponible";
}
?>
```

## Beneficios en SiteGround:

- **Mejor rendimiento** para consultas frecuentes
- **Reducción de carga** en la base de datos
- **Respuestas más rápidas** para datos geográficos
- **Cache automático** de contenido destacado