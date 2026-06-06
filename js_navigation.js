// File: js/navigation.js
// Navigation and Mobile Menu Handling

document.addEventListener('DOMContentLoaded', function() {
    initializeMobileMenu();
    initializeDropdowns();
    handleWindowResize();
});

/**
 * Initialize mobile menu toggle functionality
 */
function initializeMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainMenu = document.getElementById('mainMenu');
    
    if (!mobileMenuBtn || !mainMenu) return;
    
    // Toggle menu on button click
    mobileMenuBtn.addEventListener('click', function(e) {
        e.preventDefault();
        toggleMobileMenu();
    });
    
    // Close menu when clicking on links
    mainMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function() {
            closeMobileMenu();
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('nav') && !e.target.closest('.mobile-menu-btn')) {
            closeMobileMenu();
        }
    });
    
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
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainMenu = document.getElementById('mainMenu');
    
    if (!mainMenu) return;
    
    mainMenu.classList.toggle('active');
    mobileMenuBtn.classList.toggle('active');
    mobileMenuBtn.setAttribute('aria-expanded', 
        mobileMenuBtn.classList.contains('active') ? 'true' : 'false');
}

/**
 * Open mobile menu
 */
function openMobileMenu() {
    const mainMenu = document.getElementById('mainMenu');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    
    if (mainMenu && !mainMenu.classList.contains('active')) {
        mainMenu.classList.add('active');
        mobileMenuBtn.classList.add('active');
        mobileMenuBtn.setAttribute('aria-expanded', 'true');
    }
}

/**
 * Close mobile menu
 */
function closeMobileMenu() {
    const mainMenu = document.getElementById('mainMenu');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    
    if (mainMenu && mainMenu.classList.contains('active')) {
        mainMenu.classList.remove('active');
        mobileMenuBtn.classList.remove('active');
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
    }
}

/**
 * Initialize dropdown menu handling
 */
function initializeDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (!link || !menu) return;
        
        // Keyboard navigation
        link.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown(dropdown);
            }
        });
        
        // Submenu keyboard navigation
        menu.querySelectorAll('a').forEach((submenuLink, index) => {
            submenuLink.addEventListener('keydown', function(e) {
                const items = Array.from(menu.querySelectorAll('a'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = (index + 1) % items.length;
                    items[nextIndex].focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = (index - 1 + items.length) % items.length;
                    items[prevIndex].focus();
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeDropdown(dropdown);
                    link.focus();
                }
            });
        });
    });
}

/**
 * Toggle dropdown menu
 * @param {Element} dropdown - Dropdown element
 */
function toggleDropdown(dropdown) {
    const menu = dropdown.querySelector('.dropdown-menu');
    if (!menu) return;
    
    if (window.innerWidth <= 768) {
        // Mobile: toggle visibility
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
}

/**
 * Close dropdown menu
 * @param {Element} dropdown - Dropdown element
 */
function closeDropdown(dropdown) {
    const menu = dropdown.querySelector('.dropdown-menu');
    if (menu && window.innerWidth <= 768) {
        menu.style.display = 'none';
    }
}

/**
 * Handle window resize events
 */
function handleWindowResize() {
    window.addEventListener('resize', debounceResize(function() {
        if (window.innerWidth > 768) {
            // Close mobile menu on desktop
            closeMobileMenu();
            
            // Reset dropdown styles
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = '';
            });
        }
    }, 250));
}

/**
 * Debounce resize handler
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time
 * @returns {Function}
 */
function debounceResize(func, wait) {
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
 * Update active navigation based on current page
 */
function updateActiveNavigation() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href.replace('.php', '').replace('pages/', ''))) {
            link.classList.add('active');
        }
    });
}

/**
 * Sticky header behavior on scroll
 */
function initializeStickyHeader() {
    const header = document.querySelector('header');
    let lastScrollTop = 0;
    
    if (!header) return;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.style.boxShadow = '0 4px 12px rgba(139, 58, 58, 0.15)';
        } else {
            header.style.boxShadow = 'none';
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });
}

/**
 * Add smooth scroll behavior for anchor links
 */
function initializeAnchorLinks() {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            
            if (targetId === '#' || targetId === '') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                // Close mobile menu if open
                closeMobileMenu();
                
                // Scroll to target
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Update URL
                window.history.pushState(null, null, targetId);
            }
        });
    });
}

/**
 * Add search functionality to navigation
 */
function initializeSearchToggle() {
    const searchBtn = document.querySelector('.search-btn');
    const searchForm = document.querySelector('.search-form');
    
    if (!searchBtn || !searchForm) return;
    
    searchBtn.addEventListener('click', function(e) {
        e.preventDefault();
        searchForm.classList.toggle('active');
        
        if (searchForm.classList.contains('active')) {
            searchForm.querySelector('input[type="search"]')?.focus();
        }
    });
}

/**
 * Initialize all navigation features
 */
function initializeNavigation() {
    updateActiveNavigation();
    initializeStickyHeader();
    initializeAnchorLinks();
    initializeSearchToggle();
}

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeNavigation);
} else {
    initializeNavigation();
}

// Expose functions to window
window.navigationUtils = {
    toggleMobileMenu,
    openMobileMenu,
    closeMobileMenu,
    updateActiveNavigation
};

console.log('Navigation JS loaded');
