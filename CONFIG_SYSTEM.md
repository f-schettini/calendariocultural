# 🎯 Sistema de Configuración Unificado

## 🚀 Inicio Rápido

### 1️⃣ Cambiar Ambiente
```javascript
// app.config.js - SOLO CAMBIAR ESTA LÍNEA
production: false,  // ← Cambiar a true para producción
```

### 2️⃣ Verificar Configuración
- 🌐 **Web:** `http://localhost/calendario-cultural/switch-environment.php`
- 🔍 **Test:** `http://localhost/calendario-cultural/test-config.php`
- 👨💼 **Admin:** Panel debug en esquina inferior derecha

## 📁 Estructura del Sistema

```
calendario-cultural/
├── 🎯 app.config.js              # Configuración central
├── 🔄 switch-environment.php     # Cambio rápido de ambiente
├── 🔍 test-config.php           # Verificación completa
├── 📱 debug-panel.php           # Panel visual
├── admin/config/environment.php  # Config Admin
├── api/config/environment.php    # Config API
├── web/config/environment.php    # Config Web
└── react/
    ├── lib/config.ts            # Config React
    └── components/EnvironmentBadge.tsx
```

## 🎨 Características del Diseño

### ✨ Visual Mejorado
- 🎨 Emojis para mejor identificación
- 🎯 Colores por ambiente (Verde=Dev, Rojo=Prod)
- 📱 Responsive y moderno
- ⚡ Cambio instantáneo

### 🛠️ Funcionalidades
- 🔄 Cambio con un clic
- 🔍 Verificación completa
- 📊 Debug visual
- 🌐 Soporte multi-plataforma

## 🎯 Uso en Código

### PHP (Admin/API/Web)
```php
<?php
require_once 'config/environment.php';

// Usar configuración
$apiUrl = Environment::apiUrl();
$isProduction = Environment::isProduction();
?>
```

### React/TypeScript
```typescript
import CONFIG from '../lib/config';

// Usar configuración
const apiUrl = CONFIG.apiUrl;
const isProduction = CONFIG.production;
```

### JavaScript (Browser)
```javascript
// Configuración disponible globalmente
const apiUrl = APP_CONFIG.apiUrl;
const isProduction = APP_CONFIG.production;
```

## 🎨 Componentes Visuales

### Debug Panel (PHP)
```php
<?php include 'debug-panel.php'; ?>
```

### Environment Badge (React)
```tsx
import EnvironmentBadge from '../components/EnvironmentBadge';

function App() {
  return (
    <div>
      {/* Tu app */}
      <EnvironmentBadge />
    </div>
  );
}
```

## 🔧 Configuraciones por Ambiente

| Configuración | Desarrollo | Producción |
|---------------|------------|------------|
| 🌐 Base URL | localhost/calendario-cultural | calendariocultural.org |
| 🗄️ Database | calendariocultural | dbbcgpogfmjwew |
| 📝 Logs | Habilitados | Solo errores |
| ⚡ Cache | Deshabilitado | Habilitado |
| 🔒 CORS | localhost:3000 | calendariocultural.org |

## 🎯 Ventajas del Sistema

### ✅ Beneficios
- 🎯 **Un solo archivo** para toda la configuración
- ⚡ **Cambio instantáneo** entre ambientes
- 🔍 **Debug visual** del ambiente actual
- 🌐 **Soporte completo** PHP + React + JavaScript
- 📱 **Interfaz moderna** para gestión

### 🚀 Productividad
- ⏱️ **Ahorro de tiempo** en configuración
- 🎯 **Menos errores** de configuración
- 🔄 **Deploy simplificado**
- 📊 **Monitoreo visual** del ambiente

## 🎨 Diseño Visual

El sistema utiliza un diseño moderno con:
- 🎨 **Emojis** para identificación rápida
- 🎯 **Colores semánticos** (Verde/Rojo)
- 📱 **Responsive design**
- ⚡ **Animaciones suaves**
- 🔍 **Información contextual**

¡Sistema completo y listo para usar! 🚀