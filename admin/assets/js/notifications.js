// Sistema de Notificaciones
class NotificationSystem {
    constructor() {
        this.container = this.createContainer();
        this.init();
    }

    init() {
        // Mostrar notificaciones desde URL params
        const urlParams = new URLSearchParams(window.location.search);
        
        if (urlParams.has('success')) {
            const type = urlParams.get('success');
            const messages = {
                'created': 'Registro creado exitosamente',
                'updated': 'Registro actualizado exitosamente',
                'deleted': 'Registro eliminado exitosamente'
            };
            this.show(messages[type] || 'Operación exitosa', 'success');
        }
        
        if (urlParams.has('error')) {
            const type = urlParams.get('error');
            const messages = {
                'not_found': 'Registro no encontrado',
                'missing_id': 'ID requerido',
                'delete_failed': 'Error al eliminar el registro',
                'access_denied': 'Acceso denegado'
            };
            this.show(messages[type] || 'Error en la operación', 'error');
        }
    }

    createContainer() {
        const container = document.createElement('div');
        container.id = 'notification-container';
        container.style.cssText = `
            position: fixed;
            top: 90px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        `;
        document.body.appendChild(container);
        return container;
    }

    show(message, type = 'info', duration = 5000) {
        const notification = this.createNotification(message, type);
        this.container.appendChild(notification);

        // Animación de entrada
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        // Auto-remove
        setTimeout(() => {
            this.remove(notification);
        }, duration);

        return notification;
    }

    createNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${this.getBootstrapType(type)} alert-dismissible fade kt-animate`;
        
        const icon = this.getIcon(type);
        
        notification.innerHTML = `
            <i class="bi ${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" onclick="notificationSystem.remove(this.parentElement)"></button>
        `;

        return notification;
    }

    getBootstrapType(type) {
        const typeMap = {
            'success': 'success',
            'error': 'danger',
            'warning': 'warning',
            'info': 'info'
        };
        return typeMap[type] || 'info';
    }

    getIcon(type) {
        const iconMap = {
            'success': 'bi-check-circle',
            'error': 'bi-exclamation-triangle',
            'warning': 'bi-exclamation-circle',
            'info': 'bi-info-circle'
        };
        return iconMap[type] || 'bi-info-circle';
    }

    remove(notification) {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 150);
    }

    // Métodos de conveniencia
    success(message, duration) {
        return this.show(message, 'success', duration);
    }

    error(message, duration) {
        return this.show(message, 'error', duration);
    }

    warning(message, duration) {
        return this.show(message, 'warning', duration);
    }

    info(message, duration) {
        return this.show(message, 'info', duration);
    }
}

// Inicializar sistema de notificaciones
document.addEventListener('DOMContentLoaded', () => {
    window.notificationSystem = new NotificationSystem();
});

// Funciones globales para compatibilidad
function showNotification(message, type = 'info', duration = 5000) {
    if (window.notificationSystem) {
        return window.notificationSystem.show(message, type, duration);
    }
}

function showSuccess(message, duration) {
    return showNotification(message, 'success', duration);
}

function showError(message, duration) {
    return showNotification(message, 'error', duration);
}

function showWarning(message, duration) {
    return showNotification(message, 'warning', duration);
}

function showInfo(message, duration) {
    return showNotification(message, 'info', duration);
}