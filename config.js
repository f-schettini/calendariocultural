// Legacy config file - redirects to app.config.js
if (typeof APP_CONFIG === 'undefined' && typeof window !== 'undefined') {
    // Load app.config.js if not already loaded
    const script = document.createElement('script');
    script.src = 'app.config.js';
    document.head.appendChild(script);
}