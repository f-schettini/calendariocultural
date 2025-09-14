# 🌍 Configuración de Ambientes - Calendario Cultural

## ⚡ Cambio Rápido de Ambiente

### Archivo Único de Configuración
**Archivo:** `app.config.js`
```javascript
const APP_CONFIG = {
  production: false,  // Cambiar a true para producción
  // Todas las configuraciones centralizadas
};
```

**¡Solo cambiar una línea para todo el sistema!**

## 🌍 Configuraciones por Ambiente

### Desarrollo (production: false)
- **Base URL:** http://localhost/calendario-cultural
- **Web URL:** http://localhost/calendario-cultural
- **Admin URL:** http://localhost/calendario-cultural/admin
- **API URL:** http://localhost/calendario-cultural/api
- **React URL:** http://localhost:3000
- **Base de datos:** calendariocultural
- **CORS:** localhost:3000, 127.0.0.1:3000
- **Debug:** Habilitado

### Producción (production: true)
- **Base URL:** https://calendariocultural.org
- **Web URL:** https://calendariocultural.org
- **Admin URL:** https://calendariocultural.org/admin
- **API URL:** https://calendariocultural.org/api
- **React URL:** https://calendariocultural.org
- **Base de datos:** calendariocultural_prod
- **CORS:** calendariocultural.org, calendariocultural.org/admin
- **Debug:** Deshabilitado

## 📝 Pasos para Cambiar a Producción

1. **Único cambio:**
   ```javascript
   // app.config.js
   production: true,
   ```

2. **Configuraciones automáticas:**
   - URLs de producción
   - Base de datos de producción
   - Logs a archivo habilitados
   - Cache habilitado
   - CORS de producción

## 🔍 Verificación de Ambiente

- **Debug Panel:** Esquina inferior derecha muestra ambiente actual
- **Switch Interface:** `/switch-environment.php` - Cambio visual de ambiente
- **Test Page:** `/test-config.php` muestra configuración completa
- **API Health:** `/api/public/test-health.php` - Estado de la API
- **React Badge:** Componente `EnvironmentBadge` en React

## 📁 Configuraciones Incluidas

- **URLs:** Web, Admin, API, React por ambiente
- **Base de datos:** Credenciales por ambiente
- **Logs:** Archivo/consola, niveles por ambiente
- **Cache:** TTL por ambiente
- **CORS:** Orígenes permitidos por ambiente

## 🛠️ Herramientas Incluidas

### Archivos de Configuración
- `app.config.js` - Configuración central 🎯
- `admin/config/environment.php` - Admin Panel
- `api/config/environment.php` - Backend API
- `web/config/environment.php` - Frontend Web
- `react/lib/config.ts` - React App

### Herramientas de Debug
- `debug-panel.php` - Panel visual de ambiente
- `test-config.php` - Verificación completa
- `switch-environment.php` - Cambio rápido de ambiente
- `EnvironmentBadge.tsx` - Badge para React

## ⚠️ Importante

- 🎯 Solo un archivo para toda la configuración
- 📝 Logs automáticos según ambiente
- 🔒 Nunca commitear credenciales de producción
- 🔄 Cambio instantáneo entre ambientes