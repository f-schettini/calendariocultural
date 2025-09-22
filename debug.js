// Debug script - ejecutar inmediatamente
console.log('=== DEBUG SCRIPT STARTED ===');

// Check if DOM is ready
console.log('DOM readyState:', document.readyState);

// Check for preloader
const preloader = document.getElementById('preloader');
console.log('Preloader found:', !!preloader);
if (preloader) {
    console.log('Preloader display:', preloader.style.display);
    console.log('Preloader computed display:', window.getComputedStyle(preloader).display);
    // Force hide it
    preloader.style.display = 'none';
    preloader.remove();
    console.log('Preloader removed');
}

// Check for layer
const layer = document.querySelector('.layer');
console.log('Layer found:', !!layer);
if (layer) {
    console.log('Layer display:', layer.style.display);
    layer.style.display = 'none';
    console.log('Layer hidden');
}

// Check main elements
const elements = {
    header: document.querySelector('header'),
    container: document.querySelector('.container'),
    footer: document.querySelector('footer'),
    eventosContainer: document.getElementById('eventosContainer'),
    loading: document.getElementById('loading')
};

console.log('Elements found:');
Object.keys(elements).forEach(key => {
    const el = elements[key];
    console.log(`${key}:`, !!el);
    if (el) {
        console.log(`  - display:`, el.style.display || 'default');
        console.log(`  - visibility:`, el.style.visibility || 'default');
        console.log(`  - opacity:`, el.style.opacity || 'default');
        
        // Force show
        el.style.display = el.style.display === 'none' ? 'block' : el.style.display;
        el.style.visibility = 'visible';
        el.style.opacity = '1';
    }
});

// Check body
console.log('Body display:', document.body.style.display || 'default');
console.log('Body visibility:', document.body.style.visibility || 'default');
console.log('Body opacity:', document.body.style.opacity || 'default');

// Force show body
document.body.style.visibility = 'visible';
document.body.style.opacity = '1';

// Check for any CSS that might be hiding content
const computedBodyStyle = window.getComputedStyle(document.body);
console.log('Body computed visibility:', computedBodyStyle.visibility);
console.log('Body computed display:', computedBodyStyle.display);

console.log('=== DEBUG SCRIPT COMPLETED ===');