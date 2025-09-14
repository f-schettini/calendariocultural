<?php
// Login Admin - Calendario Cultural
require_once __DIR__ . '/config/environment.php';

session_start();

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

// Procesar login
if ($_POST) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email y contraseña son requeridos';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email inválido';
    } else {
        // Llamar a la API para autenticar
        $apiUrl = AdminEnvironment::apiUrl();
        $loginData = json_encode([
            'usuario' => $email,
            'clave' => $password
        ]);
        
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => $loginData
            ]
        ]);
        
        $response = @file_get_contents($apiUrl . '/auth/login', false, $context);
        
        if ($response) {
            $result = json_decode($response, true);
            if ($result && $result['success']) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = $result['data'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = $result['message'] ?? 'Credenciales inválidas';
            }
        } else {
            // Fallback para desarrollo
            if ($email === 'admin@test.com' && $password === 'password') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_email'] = $email;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Error de conexión con el servidor';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Calendario Cultural</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="icon" href="http://localhost/calendario-cultural/imgs/favicon.ico">
</head>
<body>
    <div class="auth-container">
        <!-- Aside izquierdo -->
        <div class="auth-aside">
            <img src="http://localhost/calendario-cultural/imgs/logo-260.png" alt="Logo" class="auth-logo-img">
            <h2 class="auth-title">Panel de Administración<br>Calendario Cultural</h2>
        </div>
        
        <!-- Formulario de login -->
        <div class="auth-form-container">
            <form method="POST" id="loginForm" class="auth-form">
                <div class="form-header">
                    <h1 class="form-title">Iniciar Sesión</h1>
                    <div class="form-subtitle">Accede al panel administrativo</div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <div class="form-group">
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        class="form-input" 
                        placeholder="Email"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        autocomplete="email"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        class="form-input" 
                        placeholder="Contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>
                
                <div class="form-actions">
                    <div></div>
                    <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>
                
                <button type="submit" id="submitBtn" class="btn-primary">
                    <span class="btn-text">Iniciar Sesión</span>
                    <span class="btn-loading">
                        <div class="spinner"></div>
                        Iniciando...
                    </span>
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // Configuración de ambiente para JavaScript
        window.AdminEnvironment = {
            apiUrl: function() {
                return '<?php echo AdminEnvironment::apiUrl(); ?>';
            },
            isProduction: function() {
                return <?php echo AdminEnvironment::isProduction() ? 'true' : 'false'; ?>;
            }
        };
    </script>
    <script src="assets/js/login.js"></script>
</body>
</html>