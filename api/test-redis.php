<?php
// Script de verificación de Redis para SiteGround
// Subir este archivo a tu servidor y acceder via web

echo "<h2>Verificación de Redis en SiteGround</h2>";

// Verificar extensión Redis
echo "<h3>1. Extensión PHP Redis</h3>";
if (extension_loaded('redis')) {
    echo "✅ Extensión Redis está disponible<br>";
} else {
    echo "❌ Extensión Redis NO está disponible<br>";
    echo "👉 Actívala en cPanel > Select PHP Version > Extensions<br>";
}

// Verificar conexión Redis
echo "<h3>2. Conexión a Redis</h3>";
if (extension_loaded('redis')) {
    try {
        $redis = null;
        if (class_exists('\Redis')) {
            $redis = new \Redis();
        }
        $connected = $redis ? $redis->connect('127.0.0.1', 6379) : false;
        
        if ($connected) {
            echo "✅ Conexión a Redis exitosa<br>";
            
            // Test básico
            $redis->set('test_key', 'test_value', 10);
            $value = $redis->get('test_key');
            
            if ($value === 'test_value') {
                echo "✅ Test de escritura/lectura exitoso<br>";
                echo "📊 Valor almacenado: $value<br>";
            } else {
                echo "❌ Error en test de escritura/lectura<br>";
            }
            
            // Información del servidor
            $info = $redis->info();
            if ($info) {
                echo "📋 Versión Redis: " . $info['redis_version'] . "<br>";
                echo "💾 Memoria usada: " . $info['used_memory_human'] . "<br>";
            }
            
        } else {
            echo "❌ No se pudo conectar a Redis<br>";
            echo "👉 Verifica que Redis esté activado en cPanel<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
        echo "👉 Contacta soporte de SiteGround si persiste<br>";
    }
} else {
    echo "⏭️ Saltando test de conexión (extensión no disponible)<br>";
}

// Verificar configuración PHP
echo "<h3>3. Configuración PHP</h3>";
echo "🐘 Versión PHP: " . PHP_VERSION . "<br>";
echo "📁 Extensiones cargadas: " . count(get_loaded_extensions()) . "<br>";

// Mostrar extensiones relacionadas con cache
$cache_extensions = ['redis', 'memcached', 'apcu'];
foreach ($cache_extensions as $ext) {
    $status = extension_loaded($ext) ? "✅" : "❌";
    echo "$status $ext<br>";
}

echo "<hr>";
echo "<p><strong>Siguiente paso:</strong> Si todo está ✅, tu API ya puede usar Redis cache.</p>";
echo "<p><strong>Test API:</strong> <a href='/api/cache/status'>/api/cache/status</a></p>";
?>