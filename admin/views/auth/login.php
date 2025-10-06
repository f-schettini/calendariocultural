<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Calendario Cultural</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/login.css">
    <link rel="icon" href="<?= BASE_URL ?>assets/images/favicon.ico">
    <style>
        /* CSS inline como fallback */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-container { display: flex; width: 100%; max-width: 1200px; min-height: 600px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .auth-aside { flex: 1; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 60px 40px; color: white; text-align: center; }
        .auth-logo-img { width: 120px; height: auto; margin-bottom: 30px; filter: brightness(0) invert(1); }
        .auth-title { font-size: 28px; font-weight: 400; line-height: 1.4; margin: 0; }
        .auth-form-container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 60px 40px; }
        .auth-form { width: 100%; max-width: 400px; }
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-title { font-size: 32px; font-weight: 700; color: #1e2129; margin-bottom: 10px; }
        .form-subtitle { color: #7e8299; font-size: 16px; font-weight: 500; }
        .form-group { margin-bottom: 20px; }
        .form-input { width: 100%; padding: 16px 20px; border: 1px solid #e1e3ea; border-radius: 10px; font-size: 16px; font-weight: 500; background: transparent; transition: all 0.3s ease; }
        .form-input:focus { outline: none; border-color: #3699ff; box-shadow: 0 0 0 3px rgba(54, 153, 255, 0.1); }
        .form-input::placeholder { color: #b5b5c3; }
        .form-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .forgot-link { color: #3699ff; text-decoration: none; font-weight: 500; font-size: 14px; }
        .btn-primary { width: 100%; padding: 16px; background: #3699ff; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .btn-primary:hover { background: #2884ef; transform: translateY(-1px); box-shadow: 0 8px 25px rgba(54, 153, 255, 0.3); }
        .btn-loading { display: none; align-items: center; justify-content: center; gap: 10px; }
        .spinner { width: 20px; height: 20px; border: 2px solid rgba(255,255,255,0.3); border-top: 2px solid white; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-error { background: #ffe2e5; color: #f1416c; border: 1px solid #f7c8ce; }
        @media (max-width: 768px) { .auth-container { flex-direction: column; margin: 20px; min-height: auto; } .auth-aside { padding: 40px 20px; } .auth-form-container { padding: 40px 20px; } .form-title { font-size: 28px; } }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Aside izquierdo -->
        <div class="auth-aside">
            <div style="width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 30px; font-size: 48px; font-weight: bold;">CC</div>
            <h2 class="auth-title">Panel de Administración<br>Calendario Cultural</h2>
        </div>
        
        <!-- Formulario de login -->
        <div class="auth-form-container">
            <form method="POST" id="loginForm" class="auth-form">
                <div class="form-header">
                    <h1 class="form-title">Iniciar Sesión</h1>
                    <div class="form-subtitle">Accede al panel administrativo</div>
                </div>
                
                <?php if (isset($error) && !empty($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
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
                    <div class="password-input-container" style="position: relative;">
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            class="form-input" 
                            placeholder="Contraseña"
                            autocomplete="current-password"
                            style="padding-right: 50px;"
                            required
                        >
                        <button 
                            type="button" 
                            id="togglePassword" 
                            class="password-toggle"
                            style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #b5b5c3; font-size: 18px;"
                            title="Mostrar/Ocultar contraseña"
                        >
                            <i id="eyeIcon" class="👁️" style="font-style: normal;">👁️</i>
                        </button>
                    </div>
                </div>
                
                <div class="form-actions">
                    <div></div>
                    <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>
                
                <button type="submit" class="btn-primary">
                    Iniciar Sesión
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = '🙈'; // See-no-evil monkey emoji
                this.title = 'Ocultar contraseña';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = '👁️'; // Eye emoji
                this.title = 'Mostrar contraseña';
            }
        });
    </script>
</body>
</html>