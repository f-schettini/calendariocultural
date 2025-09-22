// Fix preloader and ensure content visibility
document.addEventListener('DOMContentLoaded', function() {
    console.log('Preloader fix initialized');
    
    // Force hide preloader immediately
    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.style.display = 'none';
        console.log('Preloader hidden');
    }
    
    // Ensure body is visible
    document.body.style.visibility = 'visible';
    document.body.style.opacity = '1';
    
    // Remove any overlay layers that might be blocking content
    const layer = document.querySelector('.layer');
    if (layer) {
        layer.style.display = 'none';
        console.log('Layer hidden');
    }
    
    // Force show main content containers
    const containers = [
        '.container',
        '#eventosContainer',
        'header',
        'footer',
        'main'
    ];
    
    containers.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(element => {
            element.style.visibility = 'visible';
            element.style.opacity = '1';
            element.style.display = element.style.display === 'none' ? 'block' : element.style.display;
        });
    });
    
    console.log('Content visibility ensured');
});

// Backup - force show content after a short delay
setTimeout(() => {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.style.display = 'none';
    }
    
    document.body.style.visibility = 'visible';
    document.body.style.opacity = '1';
    
    const layer = document.querySelector('.layer');
    if (layer) {
        layer.style.display = 'none';
    }
    
    console.log('Backup content show executed');
}, 100);