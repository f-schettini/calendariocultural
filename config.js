// Configuración de ambiente - Calendario Cultural
const CONFIG = {
  // Cambiar a true para producción
  production: false,
  
  // URLs por ambiente para cada módulo
  urls: {
    development: {
      base: "http://localhost/calendario-cultural",
      admin: "http://localhost/calendario-cultural/admin",
      api: "http://localhost/calendario-cultural/api",
      react: "http://localhost:3000"
    },
    production: {
      base: "https://calendariocultural.org",
      admin: "https://admin.calendariocultural.org",
      api: "https://api.calendariocultural.org",
      react: "https://calendariocultural.org"
    }
  },
  
  // Base de datos por ambiente
  database: {
    development: {
      host: "localhost",
      name: "calendariocultural",
      username: "root",
      password: ""
    },
    production: {
      host: "localhost",
      name: "calendariocultural_prod",
      username: "calendariocultural_user",
      password: "your_production_password"
    }
  },
  
  // Obtener configuración actual
  get current() {
    return this.production ? 'production' : 'development';
  },
  
  get baseUrl() {
    return this.urls[this.current].base;
  },
  
  get adminUrl() {
    return this.urls[this.current].admin;
  },
  
  get apiUrl() {
    return this.urls[this.current].api;
  },
  
  get reactUrl() {
    return this.urls[this.current].react;
  },
  
  get db() {
    return this.database[this.current];
  }
};

// Para Node.js (backend)
if (typeof module !== 'undefined' && module.exports) {
  module.exports = CONFIG;
}

// Para browser (frontend)
if (typeof window !== 'undefined') {
  window.CONFIG = CONFIG;
}