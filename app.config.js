// ========================================
// 🌍 CONFIGURACIÓN GLOBAL - CALENDARIO CULTURAL
// ========================================
// ⚠️  SOLO CAMBIAR UNA LÍNEA PARA TODO EL SISTEMA
// ========================================

const APP_CONFIG = {
  // 🔧 AMBIENTE (Solo cambiar esta línea)
  production: false, // ⚠️ Cambiar a true para producción
  
  // 🌐 URLs POR AMBIENTE
  urls: {
    development: {
      base: "http://localhost/calendario-cultural",
      web: "http://localhost/calendario-cultural",
      admin: "http://localhost/calendario-cultural/admin",
      api: "http://localhost/calendario-cultural/api",
      react: "http://localhost:3000",
      uploads: "http://localhost/calendario-cultural"
    },
    production: {
      base: "https://calendariocultural.org",
      web: "https://calendariocultural.org",
      admin: "https://calendariocultural.org/admin",
      api: "https://calendariocultural.org/api",
      react: "https://calendariocultural.org",
      uploads: "https://calendariocultural.org"
    }
  },
  
  // 🗄️ BASE DE DATOS
  database: {
    development: {
      host: "localhost",
      name: "calendariocultural",
      username: "root",
      password: ""
    },
    production: {
      host: "localhost",
      name: "dbbcgpogfmjwew",
      username: "uf5iqziku0okt",
      password: "1joyuwhtbg7g"
    }
  },
  
  // 📝 LOGS
  logs: {
    development: {
      enabled: false,
      file_logging: false,
      console_logging: false,
      level: "debug", // debug, info, warning, error
      path: "./logs/"
    },
    production: {
      enabled: false,
      file_logging: false,
      console_logging: false,
      level: "error",
      path: "./logs/"
    }
  },
  
  // 🔒 CORS
  cors: {
    development: ["http://localhost:3000", "http://127.0.0.1:3000"],
    production: ["https://calendariocultural.org", "https://calendariocultural.org/admin"]
  },
  
  // ⚡ CACHE
  cache: {
    development: {
      enabled: false,
      ttl: 300 // 5 minutos
    },
    production: {
      enabled: true,
      ttl: 3600 // 1 hora
    }
  },
  
  // 🎯 GETTERS DINÁMICOS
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
  
  get webUrl() {
    return this.urls[this.current].web;
  },
  
  get reactUrl() {
    return this.urls[this.current].react;
  },
  
  get db() {
    return this.database[this.current];
  },
  
  get log() {
    return this.logs[this.current];
  },
  
  get corsOrigins() {
    return this.cors[this.current];
  },
  
  get cacheConfig() {
    return this.cache[this.current];
  },
  
  get uploadsUrl() {
    return this.urls[this.current].uploads;
  }
};

// Para Node.js (backend)
if (typeof module !== 'undefined' && module.exports) {
  module.exports = APP_CONFIG;
}

// Para browser (frontend)
if (typeof window !== 'undefined') {
  window.APP_CONFIG = APP_CONFIG;
}