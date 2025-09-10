// Service Worker Registration - Essential Features Only
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/wp-content/themes/wppoland/sw.js')
            .then(function(registration) {
                console.log('ServiceWorker registered successfully');
                
                // Check for updates
                registration.addEventListener('updatefound', function() {
                    const newWorker = registration.installing;
                    newWorker.addEventListener('statechange', function() {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // Auto-reload for updates
                            window.location.reload();
                        }
                    });
                });
            })
            .catch(function(err) {
                console.log('ServiceWorker registration failed:', err);
            });
    });
}

// Preload next page on hover for better performance
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href^="/"]');
    
    links.forEach(function(link) {
        link.addEventListener('mouseenter', function() {
            const href = this.getAttribute('href');
            if (href && !href.includes('#') && !href.includes('admin')) {
                // Prefetch the page
                const linkElement = document.createElement('link');
                linkElement.rel = 'prefetch';
                linkElement.href = href;
                document.head.appendChild(linkElement);
            }
        });
    });
});
