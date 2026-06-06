// File: js/main.js
// Main JavaScript functionality for St. Lawrence School Website

/**
 * Initialize page on document ready
 */
document.addEventListener('DOMContentLoaded', function() {
    initializeAnimations();
    initializeBackToTopButton();
    initializeScrollEffects();
    initializeLazyLoading();
    initializeNewsletterForm();
});

/**
 * Initialize scroll animations using GSAP ScrollTrigger
 */
function initializeAnimations() {
    gsap.registerPlugin(ScrollTrigger);
    
    // Animate cards on scroll
    gsap.utils.toArray('.card').forEach((card) => {
        gsap.from(card, {
            opacity: 0,
            y: 30,
            duration: 0.6,
            scrollTrigger: {
                trigger: card,
                start: 'top 80%',
                end: 'top 50%',
                scrub: false,
                markers: false
            }
        });
    });
    
    // Animate testimonials
    gsap.utils.toArray('.testimonial').forEach((testimonial) => {
        gsap.from(testimonial, {
            opacity: 0,
            x: -30,
            duration: 0.6,
            scrollTrigger: {
                trigger: testimonial,
                start: 'top 80%',
                scrub: false
            }
        });
    });
    
    // Animate section headings
    gsap.utils.toArray('h2, h3').forEach((heading) => {
        gsap.from(heading, {
            opacity: 0,
            y: 20,
            duration: 0.5,
            scrollTrigger: {
                trigger: heading,
                start: 'top 85%',
                scrub: false
            }
        });
    });
    
    // Animate stat counters
    gsap.utils.toArray('.stat-number').forEach((stat) => {
        const target = parseInt(stat.getAttribute('data-target'));
        gsap.to(stat, {
            textContent: target,
            duration: 2,
            ease: 'power2.out',
            snap: { textContent: 1 },
            scrollTrigger: {
                trigger: stat,
                start: 'top 80%',
                scrub: false,
                once: true
            }
        });
    });
}

/**
 * Initialize Back to Top button functionality
 */
function initializeBackToTopButton() {
    const backToTopBtn = document.getElementById('backToTopBtn');
    
    if (!backToTopBtn) return;
    
    // Show/hide button based on scroll position
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'flex';
            backToTopBtn.style.alignItems = 'center';
            backToTopBtn.style.justifyContent = 'center';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    // Scroll to top smoothly
    backToTopBtn.addEventListener('click', function() {
        gsap.to(window, {
            duration: 0.8,
            scrollTo: 0,
            ease: 'power2.out'
        });
    });
}

/**
 * Initialize scroll effects
 */
function initializeScrollEffects() {
    // Add animation to elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe elements with animation class
    document.querySelectorAll('[data-animate]').forEach(element => {
        observer.observe(element);
    });
}

/**
 * Initialize lazy loading for images
 */
function initializeLazyLoading() {
    // Use native lazy loading if supported
    if ('loading' in HTMLImageElement.prototype) {
        document.querySelectorAll('img[data-lazy]').forEach(img => {
            img.setAttribute('loading', 'lazy');
        });
    } else {
        // Fallback for older browsers
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.lazy;
                    img.removeAttribute('data-lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-lazy]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

/**
 * Initialize newsletter form
 */
function initializeNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    const messageDiv = document.getElementById('newsletterMessage');
    
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const email = form.querySelector('input[name="email"]').value;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Validate email
        if (!isValidEmail(email)) {
            showMessage(messageDiv, 'Please enter a valid email address', 'error');
            return;
        }
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
        
        try {
            const response = await fetch('<?php echo SITE_URL; ?>api/newsletter.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=subscribe&email=' + encodeURIComponent(email)
            });
            
            const data = await response.json();
            
            if (data.success) {
                showMessage(messageDiv, data.message, 'success');
                form.reset();
            } else {
                showMessage(messageDiv, data.message, 'error');
            }
        } catch (error) {
            showMessage(messageDiv, 'An error occurred. Please try again.', 'error');
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Subscribe';
        }
    });
}

/**
 * Show message in specified element
 * @param {Element} element - Target element
 * @param {string} message - Message text
 * @param {string} type - Message type (success, error, warning, info)
 */
function showMessage(element, message, type = 'info') {
    element.className = 'alert alert-' + type;
    element.innerHTML = message;
    element.style.display = 'block';
    
    // Auto-hide success messages after 5 seconds
    if (type === 'success') {
        setTimeout(() => {
            element.style.display = 'none';
        }, 5000);
    }
}

/**
 * Validate email address
 * @param {string} email - Email to validate
 * @returns {boolean}
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Format number with commas
 * @param {number} num - Number to format
 * @returns {string}
 */
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

/**
 * Get query parameter from URL
 * @param {string} param - Parameter name
 * @returns {string|null}
 */
function getQueryParameter(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

/**
 * Smooth scroll to element
 * @param {string} selector - CSS selector of target element
 */
function smoothScrollTo(selector) {
    const element = document.querySelector(selector);
    if (element) {
        gsap.to(window, {
            duration: 0.8,
            scrollTo: {
                y: element,
                offsetY: 80
            },
            ease: 'power2.out'
        });
    }
}

/**
 * Add active class to current navigation item
 */
function updateActiveNavigation() {
    const currentPath = window.location.pathname;
    document.querySelectorAll('nav a').forEach(link => {
        if (link.pathname === currentPath) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

/**
 * Debounce function for performance optimization
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function}
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function for performance optimization
 * @param {Function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @returns {Function}
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Initialize utility functions on window
 */
window.schoolWebsite = {
    smoothScrollTo: smoothScrollTo,
    getQueryParameter: getQueryParameter,
    formatNumber: formatNumber,
    isValidEmail: isValidEmail,
    showMessage: showMessage,
    debounce: debounce,
    throttle: throttle
};

// Log that script loaded successfully
console.log('St. Lawrence School Website - Main JS loaded');
