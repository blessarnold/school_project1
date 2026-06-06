// File: js/utility.js
// Utility Functions and Helpers

/**
 * Log with style
 * @param {string} message - Message to log
 * @param {string} style - CSS style
 */
function styledLog(message, style = 'color: #8B3A3A; font-weight: bold;') {
    console.log('%c' + message, style);
}

/**
 * Get element by ID
 * @param {string} id - Element ID
 * @returns {Element|null}
 */
function getById(id) {
    return document.getElementById(id);
}

/**
 * Get elements by selector
 * @param {string} selector - CSS selector
 * @returns {NodeList}
 */
function getBySelector(selector) {
    return document.querySelectorAll(selector);
}

/**
 * Add class to element
 * @param {Element} element - Target element
 * @param {string} className - Class name
 */
function addClass(element, className) {
    if (element) {
        element.classList.add(className);
    }
}

/**
 * Remove class from element
 * @param {Element} element - Target element
 * @param {string} className - Class name
 */
function removeClass(element, className) {
    if (element) {
        element.classList.remove(className);
    }
}

/**
 * Toggle class on element
 * @param {Element} element - Target element
 * @param {string} className - Class name
 */
function toggleClass(element, className) {
    if (element) {
        element.classList.toggle(className);
    }
}

/**
 * Check if element has class
 * @param {Element} element - Target element
 * @param {string} className - Class name
 * @returns {boolean}
 */
function hasClass(element, className) {
    return element && element.classList.contains(className);
}

/**
 * Set attribute on element
 * @param {Element} element - Target element
 * @param {string} attr - Attribute name
 * @param {string} value - Attribute value
 */
function setAttr(element, attr, value) {
    if (element) {
        element.setAttribute(attr, value);
    }
}

/**
 * Get attribute from element
 * @param {Element} element - Target element
 * @param {string} attr - Attribute name
 * @returns {string|null}
 */
function getAttr(element, attr) {
    return element ? element.getAttribute(attr) : null;
}

/**
 * Set element content
 * @param {Element} element - Target element
 * @param {string} content - HTML content
 */
function setContent(element, content) {
    if (element) {
        element.innerHTML = content;
    }
}

/**
 * Get element content
 * @param {Element} element - Target element
 * @returns {string}
 */
function getContent(element) {
    return element ? element.innerHTML : '';
}

/**
 * Create element
 * @param {string} tag - HTML tag
 * @param {Object} attributes - Element attributes
 * @param {string} content - Element content
 * @returns {Element}
 */
function createElement(tag, attributes = {}, content = '') {
    const element = document.createElement(tag);
    
    Object.keys(attributes).forEach(key => {
        element.setAttribute(key, attributes[key]);
    });
    
    if (content) {
        element.innerHTML = content;
    }
    
    return element;
}

/**
 * Append element to parent
 * @param {Element} parent - Parent element
 * @param {Element} child - Child element
 */
function append(parent, child) {
    if (parent && child) {
        parent.appendChild(child);
    }
}

/**
 * Remove element from DOM
 * @param {Element} element - Element to remove
 */
function remove(element) {
    if (element && element.parentElement) {
        element.parentElement.removeChild(element);
    }
}

/**
 * Format date to readable string
 * @param {Date|string} date - Date object or string
 * @param {string} format - Format pattern (default: 'MMMM DD, YYYY')
 * @returns {string}
 */
function formatDate(date, format = 'MMMM DD, YYYY') {
    const d = new Date(date);
    
    const months = ['January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'];
    const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    
    const replacements = {
        'YYYY': d.getFullYear(),
        'YY': String(d.getFullYear()).slice(-2),
        'MMMM': months[d.getMonth()],
        'MMM': months[d.getMonth()].substring(0, 3),
        'MM': String(d.getMonth() + 1).padStart(2, '0'),
        'DD': String(d.getDate()).padStart(2, '0'),
        'D': d.getDate(),
        'DDDD': days[d.getDay()],
        'DDD': days[d.getDay()].substring(0, 3)
    };
    
    let result = format;
    Object.keys(replacements).forEach(key => {
        result = result.replace(new RegExp(key, 'g'), replacements[key]);
    });
    
    return result;
}

/**
 * Get time difference in readable format
 * @param {Date|string} date - Date to compare with now
 * @returns {string}
 */
function timeAgo(date) {
    const now = new Date();
    const time = new Date(date);
    const difference = now - time;
    
    const seconds = Math.floor(difference / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    const weeks = Math.floor(days / 7);
    const months = Math.floor(days / 30);
    const years = Math.floor(days / 365);
    
    if (seconds < 60) {
        return 'Just now';
    } else if (minutes < 60) {
        return minutes + ' minute' + (minutes > 1 ? 's' : '') + ' ago';
    } else if (hours < 24) {
        return hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
    } else if (days < 7) {
        return days + ' day' + (days > 1 ? 's' : '') + ' ago';
    } else if (weeks < 4) {
        return weeks + ' week' + (weeks > 1 ? 's' : '') + ' ago';
    } else if (months < 12) {
        return months + ' month' + (months > 1 ? 's' : '') + ' ago';
    } else {
        return years + ' year' + (years > 1 ? 's' : '') + ' ago';
    }
}

/**
 * Format currency
 * @param {number} amount - Amount to format
 * @param {string} currency - Currency code (default: 'UGX')
 * @returns {string}
 */
function formatCurrency(amount, currency = 'UGX') {
    const formatter = new Intl.NumberFormat('en-UG', {
        style: 'currency',
        currency: currency
    });
    return formatter.format(amount);
}

/**
 * Format number with separators
 * @param {number} num - Number to format
 * @param {number} decimals - Number of decimal places
 * @returns {string}
 */
function formatNumber(num, decimals = 0) {
    return Number(num).toLocaleString('en-UG', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

/**
 * Truncate text to specified length
 * @param {string} text - Text to truncate
 * @param {number} length - Maximum length
 * @param {string} suffix - Suffix (default: '...')
 * @returns {string}
 */
function truncate(text, length = 100, suffix = '...') {
    if (text.length > length) {
        return text.substring(0, length).trim() + suffix;
    }
    return text;
}

/**
 * Capitalize first letter of string
 * @param {string} text - Text to capitalize
 * @returns {string}
 */
function capitalize(text) {
    return text.charAt(0).toUpperCase() + text.slice(1);
}

/**
 * Convert string to slug
 * @param {string} text - Text to slugify
 * @returns {string}
 */
function slugify(text) {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

/**
 * Check if string is empty
 * @param {string} text - Text to check
 * @returns {boolean}
 */
function isEmpty(text) {
    return !text || text.trim() === '';
}

/**
 * Deep clone object
 * @param {Object} obj - Object to clone
 * @returns {Object}
 */
function deepClone(obj) {
    if (obj === null || typeof obj !== 'object') return obj;
    if (obj instanceof Date) return new Date(obj.getTime());
    if (obj instanceof Array) return obj.map(item => deepClone(item));
    if (obj instanceof Object) {
        const cloned = {};
        Object.keys(obj).forEach(key => {
            cloned[key] = deepClone(obj[key]);
        });
        return cloned;
    }
}

/**
 * Merge objects
 * @param {Object} target - Target object
 * @param {Object} source - Source object
 * @returns {Object}
 */
function mergeObjects(target, source) {
    Object.keys(source).forEach(key => {
        if (source[key] instanceof Object && !(source[key] instanceof Array)) {
            target[key] = mergeObjects(target[key] || {}, source[key]);
        } else {
            target[key] = source[key];
        }
    });
    return target;
}

/**
 * Convert object to query string
 * @param {Object} obj - Object to convert
 * @returns {string}
 */
function objectToQueryString(obj) {
    return Object.keys(obj)
        .map(key => encodeURIComponent(key) + '=' + encodeURIComponent(obj[key]))
        .join('&');
}

/**
 * Convert query string to object
 * @param {string} queryString - Query string to convert
 * @returns {Object}
 */
function queryStringToObject(queryString) {
    const obj = {};
    const params = new URLSearchParams(queryString);
    
    params.forEach((value, key) => {
        obj[key] = value;
    });
    
    return obj;
}

/**
 * Get query parameter
 * @param {string} param - Parameter name
 * @returns {string|null}
 */
function getQueryParam(param) {
    const params = new URLSearchParams(window.location.search);
    return params.get(param);
}

/**
 * Set page title
 * @param {string} title - Page title
 */
function setPageTitle(title) {
    document.title = title + ' | St. Lawrence S.S';
}

/**
 * Check if device is mobile
 * @returns {boolean}
 */
function isMobile() {
    return window.innerWidth <= 768;
}

/**
 * Check if device is tablet
 * @returns {boolean}
 */
function isTablet() {
    return window.innerWidth > 768 && window.innerWidth <= 1024;
}

/**
 * Check if device is desktop
 * @returns {boolean}
 */
function isDesktop() {
    return window.innerWidth > 1024;
}

/**
 * Debounce function
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function}
 */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/**
 * Throttle function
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
 * Make AJAX request
 * @param {string} url - Request URL
 * @param {Object} options - Request options
 * @returns {Promise}
 */
async function fetchData(url, options = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        }
    };
    
    const finalOptions = { ...defaultOptions, ...options };
    
    try {
        const response = await fetch(url, finalOptions);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        throw error;
    }
}

/**
 * Store data in localStorage
 * @param {string} key - Storage key
 * @param {*} value - Value to store
 */
function storeData(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.error('Storage error:', e);
    }
}

/**
 * Get data from localStorage
 * @param {string} key - Storage key
 * @returns {*|null}
 */
function getData(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('Storage error:', e);
        return null;
    }
}

/**
 * Remove data from localStorage
 * @param {string} key - Storage key
 */
function removeData(key) {
    try {
        localStorage.removeItem(key);
    } catch (e) {
        console.error('Storage error:', e);
    }
}

/**
 * Clear all localStorage
 */
function clearStorage() {
    try {
        localStorage.clear();
    } catch (e) {
        console.error('Storage error:', e);
    }
}

// Expose utilities to window
window.util = {
    getById,
    getBySelector,
    addClass,
    removeClass,
    toggleClass,
    hasClass,
    setAttr,
    getAttr,
    setContent,
    getContent,
    createElement,
    append,
    remove,
    formatDate,
    timeAgo,
    formatCurrency,
    formatNumber,
    truncate,
    capitalize,
    slugify,
    isEmpty,
    deepClone,
    mergeObjects,
    objectToQueryString,
    queryStringToObject,
    getQueryParam,
    setPageTitle,
    isMobile,
    isTablet,
    isDesktop,
    debounce,
    throttle,
    fetchData,
    storeData,
    getData,
    removeData,
    clearStorage
};

styledLog('Utility JS loaded');
