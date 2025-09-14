// Login Admin - JavaScript Simplificado
class AdminLogin {
    constructor() {
        this.form = document.getElementById('loginForm');
        this.emailInput = document.getElementById('email');
        this.passwordInput = document.getElementById('password');
        this.submitBtn = document.getElementById('submitBtn');
        this.btnText = this.submitBtn.querySelector('.btn-text');
        this.btnLoading = this.submitBtn.querySelector('.btn-loading');
        
        this.init();
    }
    
    init() {
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Validación en tiempo real
        this.emailInput.addEventListener('input', () => this.validateEmail());
        this.passwordInput.addEventListener('input', () => this.validatePassword());
    }
    
    async handleSubmit(e) {
        e.preventDefault();
        
        if (!this.validateForm()) {
            return;
        }
        
        this.setLoading(true);
        
        try {
            const response = await this.login({
                email: this.emailInput.value,
                password: this.passwordInput.value
            });
            
            if (response.success) {
                this.showAlert('Login exitoso. Redirigiendo...', 'success');
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 1000);
            } else {
                this.showAlert(response.message || 'Error en el login', 'error');
            }
        } catch (error) {
            this.showAlert('Error de conexión. Intenta nuevamente.', 'error');
        } finally {
            this.setLoading(false);
        }
    }
    
    async login(credentials) {
        // Usar la configuración de ambiente
        const apiUrl = window.AdminEnvironment ? window.AdminEnvironment.apiUrl() : '../api';
        
        const response = await fetch(`${apiUrl}/auth/login`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                usuario: credentials.email,
                clave: credentials.password
            })
        });
        
        if (!response.ok) {
            throw new Error('Error de red');
        }
        
        return await response.json();
    }
    
    validateForm() {
        let isValid = true;
        
        if (!this.validateEmail()) isValid = false;
        if (!this.validatePassword()) isValid = false;
        
        return isValid;
    }
    
    validateEmail() {
        const email = this.emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!email) {
            this.setFieldError(this.emailInput, 'El email es requerido');
            return false;
        }
        
        if (!emailRegex.test(email)) {
            this.setFieldError(this.emailInput, 'Email inválido');
            return false;
        }
        
        this.clearFieldError(this.emailInput);
        return true;
    }
    
    validatePassword() {
        const password = this.passwordInput.value;
        
        if (!password) {
            this.setFieldError(this.passwordInput, 'La contraseña es requerida');
            return false;
        }
        
        if (password.length < 6) {
            this.setFieldError(this.passwordInput, 'Mínimo 6 caracteres');
            return false;
        }
        
        this.clearFieldError(this.passwordInput);
        return true;
    }
    
    setFieldError(field, message) {
        field.style.borderColor = '#f1416c';
        field.style.boxShadow = '0 0 0 3px rgba(241, 65, 108, 0.1)';
    }
    
    clearFieldError(field) {
        field.style.borderColor = '#e1e3ea';
        field.style.boxShadow = 'none';
    }
    
    setLoading(loading) {
        if (loading) {
            this.submitBtn.disabled = true;
            this.btnText.style.display = 'none';
            this.btnLoading.style.display = 'flex';
        } else {
            this.submitBtn.disabled = false;
            this.btnText.style.display = 'block';
            this.btnLoading.style.display = 'none';
        }
    }
    
    showAlert(message, type) {
        // Remover alertas existentes
        const existingAlert = document.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.textContent = message;
        
        this.form.insertBefore(alert, this.form.firstChild);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    new AdminLogin();
});