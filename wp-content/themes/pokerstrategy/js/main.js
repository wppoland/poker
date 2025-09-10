/**
 * Main JavaScript file for WPPoland Theme
 * 
 * @package WPPoland
 * @version 1.0.0
 */

(function() {
    'use strict';

    // DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        initLazyLoading();
        initSmoothScrolling();
        initAccessibility();
        initPerformanceOptimizations();
        initMobileMenu();
    });

    /**
     * Initialize mobile menu functionality
     */
    function initMobileMenu() {
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const hamburgerButton = document.querySelector('.hamburger-button');
        
        // Hamburger button click
        if (mobileMenuToggle && hamburgerButton) {
            mobileMenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                toggleMobileMenu();
            });
        }
        
        // Close button click
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', function(e) {
                e.preventDefault();
                closeMobileMenu();
            });
        }
        
        // Overlay click to close
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', function(e) {
                if (e.target === mobileMenuOverlay) {
                    closeMobileMenu();
                }
            });
        }
        
        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileMenu();
            }
        });
    }

    /**
     * Toggle mobile menu visibility
     */
    function toggleMobileMenu() {
        const hamburgerButton = document.querySelector('.hamburger-button');
        const hamburgerLines = document.querySelectorAll('.hamburger-line');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const body = document.body;
        
        if (hamburgerButton && mobileMenuOverlay) {
            const isActive = hamburgerButton.classList.contains('active');
            
            if (isActive) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        }
    }

    /**
     * Open mobile menu
     */
    function openMobileMenu() {
        const hamburgerButton = document.querySelector('.hamburger-button');
        const hamburgerLines = document.querySelectorAll('.hamburger-line');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const body = document.body;
        
        if (hamburgerButton && mobileMenuOverlay) {
            // Add active classes
            hamburgerButton.classList.add('active');
            mobileMenuOverlay.classList.add('active');
            body.style.overflow = 'hidden';
            
            // Animate hamburger lines
            hamburgerLines.forEach((line, index) => {
                if (index === 0) {
                    line.style.transform = 'rotate(45deg) translate(5px, 5px)';
                } else if (index === 1) {
                    line.style.opacity = '0';
                } else if (index === 2) {
                    line.style.transform = 'rotate(-45deg) translate(7px, -6px)';
                }
            });
            
            // Add animation delay for menu items
            const menuItems = mobileMenuOverlay.querySelectorAll('.mobile-menu-list a, .header-item-link a');
            menuItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.3s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, 100 + (index * 50));
            });
        }
    }

    /**
     * Close mobile menu
     */
    function closeMobileMenu() {
        const hamburgerButton = document.querySelector('.hamburger-button');
        const hamburgerLines = document.querySelectorAll('.hamburger-line');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const body = document.body;
        
        if (hamburgerButton && mobileMenuOverlay) {
            // Animate menu items out
            const menuItems = mobileMenuOverlay.querySelectorAll('.mobile-menu-list a, .header-item-link a');
            menuItems.forEach((item, index) => {
                item.style.transition = 'all 0.2s ease';
                item.style.opacity = '0';
                item.style.transform = 'translateX(20px)';
            });
            
            // Close menu after animation
            setTimeout(() => {
                hamburgerButton.classList.remove('active');
                mobileMenuOverlay.classList.remove('active');
                body.style.overflow = '';
                
                // Reset hamburger lines
                hamburgerLines.forEach((line, index) => {
                    line.style.transform = 'none';
                    line.style.opacity = '1';
                });
                
                // Reset menu items for next opening
                menuItems.forEach((item) => {
                    item.style.transition = '';
                    item.style.opacity = '';
                    item.style.transform = '';
                });
            }, 200);
        }
    }

    /**
     * Initialize lazy loading for images
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.classList.remove('lazy-load');
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });

            // Observe all lazy images
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for older browsers
            document.querySelectorAll('img[data-src]').forEach(img => {
                img.src = img.dataset.src;
                img.classList.remove('lazy-load');
                img.classList.add('loaded');
            });
        }
    }

    /**
     * Initialize smooth scrolling for anchor links
     */
    function initSmoothScrolling() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Initialize accessibility features
     */
    function initAccessibility() {
        // Skip link functionality
        const skipLink = document.querySelector('.skip-link');
        if (skipLink) {
            skipLink.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.focus();
                    target.scrollIntoView();
                }
            });
        }

        // Keyboard navigation for social links
        document.querySelectorAll('.social-link').forEach(link => {
            link.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        });

        // Focus management for pagination
        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function() {
                // Focus will be managed by the page load
                setTimeout(() => {
                    const main = document.querySelector('#main');
                    if (main) {
                        main.focus();
                    }
                }, 100);
            });
        });
    }

    /**
     * Initialize performance optimizations
     */
    function initPerformanceOptimizations() {
        // Preload critical resources
        preloadCriticalResources();
        
        // Optimize images
        optimizeImages();
        
        // Defer non-critical CSS
        deferNonCriticalCSS();
    }

    /**
     * Preload critical resources
     */
    function preloadCriticalResources() {
        const criticalImages = [
            'public/image1i191-qq5r-200h.png',
            'public/screenshot202501061238031i191-g2qf-200h.png'
        ];

        criticalImages.forEach(src => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = window.location.origin + '/wp-content/themes/wppoland/' + src;
            document.head.appendChild(link);
        });
    }

    /**
     * Optimize images
     */
    function optimizeImages() {
        // Add WebP support detection
        const supportsWebP = checkWebPSupport();
        
        if (supportsWebP) {
            document.querySelectorAll('img').forEach(img => {
                const src = img.src;
                if (src && (src.includes('.jpg') || src.includes('.jpeg'))) {
                    const webpSrc = src.replace(/\.(jpg|jpeg)$/i, '.webp');
                    const webpImg = new Image();
                    webpImg.onload = function() {
                        img.src = webpSrc;
                    };
                    webpImg.src = webpSrc;
                }
            });
        }
    }

    /**
     * Check WebP support
     */
    function checkWebPSupport() {
        const canvas = document.createElement('canvas');
        canvas.width = 1;
        canvas.height = 1;
        return canvas.toDataURL('image/webp').indexOf('data:image/webp') === 0;
    }

    /**
     * Defer non-critical CSS
     */
    function deferNonCriticalCSS() {
        const nonCriticalCSS = [
            'https://unpkg.com/animate.css@4.1.1/animate.css'
        ];

        nonCriticalCSS.forEach(href => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'style';
            link.href = href;
            link.onload = function() {
                this.rel = 'stylesheet';
            };
            document.head.appendChild(link);
        });
    }

    /**
     * Utility function to debounce function calls
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    /**
     * Utility function to throttle function calls
     */
    function throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    /**
     * Handle responsive images
     */
    function handleResponsiveImages() {
        const images = document.querySelectorAll('img[data-srcset]');
        images.forEach(img => {
            if (img.dataset.srcset) {
                img.srcset = img.dataset.srcset;
            }
        });
    }

    /**
     * Initialize intersection observer for animations
     */
    function initScrollAnimations() {
        if ('IntersectionObserver' in window) {
            const animationObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.post-item, .author-section').forEach(el => {
                animationObserver.observe(el);
            });
        }
    }

    /**
     * Handle form submissions
     */
    function handleFormSubmissions() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                // Add loading state
                const submitBtn = form.querySelector('input[type="submit"], button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Loading...';
                }
            });
        });
    }

    /**
     * Initialize all features
     */
    function init() {
        initLazyLoading();
        initSmoothScrolling();
        initAccessibility();
        initPerformanceOptimizations();
        handleResponsiveImages();
        initScrollAnimations();
        handleFormSubmissions();
        initServiceWorker();
        initBioExpand();
    }

    /**
     * Initialize service worker for caching
     */
    function initServiceWorker() {
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/wp-content/themes/wppoland/sw.js')
                    .then(function(registration) {
                        console.log('ServiceWorker registration successful');
                    })
                    .catch(function(err) {
                        console.log('ServiceWorker registration failed');
                    });
            });
        }
    }

    /**
     * Initialize bio expand functionality
     */
    function initBioExpand() {
        const expandBtn = document.getElementById('expand-bio-btn');
        if (expandBtn) {
            expandBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const bioContainer = document.querySelector('.author-about-text');
                if (bioContainer) {
                    bioContainer.classList.add('expanded');
                    console.log('Bio expanded');
                }
            });
        }
    }

    /**
     * Toggle bio expand/collapse functionality (legacy support)
     */
    window.toggleBio = function() {
        const bioContainer = document.querySelector('.author-about-text');
        if (bioContainer) {
            bioContainer.classList.add('expanded');
            console.log('Bio expanded');
        } else {
            console.log('Bio container not found');
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Handle window resize
    window.addEventListener('resize', throttle(function() {
        // Handle responsive adjustments
        handleResponsiveImages();
    }, 250));

    // Handle scroll events
    window.addEventListener('scroll', throttle(function() {
        // Handle scroll-based optimizations
    }, 100));

})();
