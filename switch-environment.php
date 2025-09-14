<?php
// 🔄 Script de Cambio Rápido de Ambiente
// Cambia entre desarrollo y producción con un clic

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $configFile = __DIR__ . '/app.config.js';
    $content = file_get_contents($configFile);
    
    // Detectar ambiente actual
    $isProduction = strpos($content, 'production: true') !== false;
    
    // Cambiar al ambiente opuesto
    if ($isProduction) {
        $content = str_replace('production: true', 'production: false', $content);
        $newEnv = 'DEVELOPMENT';
    } else {
        $content = str_replace('production: false', 'production: true', $content);
        $newEnv = 'PRODUCTION';
    }
    
    file_put_contents($configFile, $content);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'new_environment' => $newEnv,
        'message' => "Ambiente cambiado a $newEnv"
    ]);
    exit;
}

// Obtener ambiente actual
$configFile = __DIR__ . '/app.config.js';
$content = file_get_contents($configFile);
$isProduction = strpos($content, 'production: true') !== false;
$currentEnv = $isProduction ? 'PRODUCTION' : 'DEVELOPMENT';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔄 Cambio de Ambiente - Calendario Cultural</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .current-env {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 24px;
            font-weight: bold;
        }
        .development { background: #d4edda; color: #155724; }
        .production { background: #f8d7da; color: #721c24; }
        .switch-btn {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-to-prod { background: #dc3545; color: white; }
        .btn-to-dev { background: #28a745; color: white; }
        .switch-btn:hover { transform: translateY(-2px); }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Cambio de Ambiente</h1>
        <p>Cambia entre desarrollo y producción con un solo clic.</p>
        
        <div class="current-env <?= strtolower($currentEnv) ?>">
            Ambiente Actual: <?= $currentEnv ?>
        </div>
        
        <?php if ($isProduction): ?>
            <div class="warning">
                ⚠️ <strong>Estás en PRODUCCIÓN</strong><br>
                Los cambios afectarán el sitio en vivo.
            </div>
            <button class="switch-btn btn-to-dev" onclick="switchEnvironment()">
                🔄 Cambiar a DESARROLLO
            </button>
        <?php else: ?>
            <button class="switch-btn btn-to-prod" onclick="switchEnvironment()">
                🔄 Cambiar a PRODUCCIÓN
            </button>
        <?php endif; ?>
        
        <div style="margin-top: 30px;">
            <h3>📋 Enlaces Rápidos</h3>
            <ul>
                <li><a href="test-config.php" target="_blank">🔍 Ver Configuración Completa</a></li>
                <li><a href="admin/" target="_blank">👨‍💼 Panel de Administración</a></li>
                <li><a href="api/public/test-health.php" target="_blank">🏥 Test de API</a></li>
                <li><a href="react/" target="_blank">⚛️ Aplicación React</a></li>
            </ul>
        </div>
    </div>

    <script>
        function switchEnvironment() {
            if (confirm('¿Estás seguro de cambiar el ambiente?')) {
                fetch('switch-environment.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    }
                })
                .catch(error => {
                    alert('Error al cambiar ambiente: ' + error);
                });
            }
        }
    </script>
</body>
</html>