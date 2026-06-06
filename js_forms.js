// File: js/forms.js
// Form Validation and Handling

document.addEventListener('DOMContentLoaded', function() {
    initializeFormValidation();
    initializeContactForm();
    initializeAdmissionsForm();
});

/**
 * Initialize form validation for all forms on page
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    validateField(this);
                }
            });
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Validate individual form field
 * @param {Element} field - Form field to validate
 * @returns {boolean}
 */
function validateField(field) {
    const type = field.type;
    const value = field.value.trim();
    const name = field.name;
    let isValid = true;
    let errorMessage = '';
    
    // Remove previous error
    removeFieldError(field);
    
    // Validation rules
    if (type === 'email') {
        if (!isValidEmail(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    } else if (type === 'tel') {
        if (!isValidPhone(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }
    } else if (type === 'date') {
        if (!isValidDate(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid date';
        }
    } else if (field.hasAttribute('required')) {
        if (value === '') {
            isValid = false;
            errorMessage = 'This field is required';
        } else if (type === 'password' && value.length < 8) {
            isValid = false;
            errorMessage = 'Password must be at least 8 characters';
        } else if (name === 'confirm_password') {
            const passwordField = field.form.querySelector('input[name="password"]');
            if (passwordField && value !== passwordField.value) {
                isValid = false;
                errorMessage = 'Passwords do not match';
            }
        }
    }
    
    if (!isValid) {
        addFieldError(field, errorMessage);
    } else {
        field.classList.remove('error');
    }
    
    return isValid;
}

/**
 * Validate entire form
 * @param {Element} form - Form to validate
 * @returns {boolean}
 */
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isFormValid = true;
    
    requiredFields.forEach(field => {
        if (!validateField(field)) {
            isFormValid = false;
        }
    });
    
    return isFormValid;
}

/**
 * Add error styling and message to field
 * @param {Element} field - Form field
 * @param {string} message - Error message
 */
function addFieldError(field, message) {
    field.classList.add('error');
    
    let errorElement = field.parentElement.querySelector('.form-error');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'form-error';
        field.parentElement.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

/**
 * Remove error styling and message from field
 * @param {Element} field - Form field
 */
function removeFieldError(field) {
    field.classList.remove('error');
    const errorElement = field.parentElement.querySelector('.form-error');
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.style.display = 'none';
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
 * Validate phone number
 * @param {string} phone - Phone to validate
 * @returns {boolean}
 */
function isValidPhone(phone) {
    // Accept various phone formats
    const phoneRegex = /^[\d\s\-\+\(\)]{7,}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

/**
 * Validate date
 * @param {string} date - Date to validate (YYYY-MM-DD format)
 * @returns {boolean}
 */
function isValidDate(date) {
    const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
    if (!dateRegex.test(date)) return false;
    
    const dateObj = new Date(date);
    return dateObj instanceof Date && !isNaN(dateObj);
}

/**
 * Check if person is 18+ years old
 * @param {string} dateOfBirth - Date of birth (YYYY-MM-DD)
 * @returns {boolean}
 */
function isAgeEighteen(dateOfBirth) {
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    return age >= 18;
}

/**
 * Initialize contact form functionality
 */
function initializeContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm(this)) {
            return;
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);
        
        // Disable submit button
        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        
        try {
            const response = await fetch('<?php echo SITE_URL ?? ""; ?>api/contact-form.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                showAlert(contactForm, 'Thank you! Your message has been sent successfully.', 'success');
                this.reset();
            } else {
                showAlert(contactForm, data.message || 'An error occurred. Please try again.', 'error');
            }
        } catch (error) {
            showAlert(contactForm, 'An error occurred. Please try again later.', 'error');
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

/**
 * Initialize admissions form functionality
 */
function initializeAdmissionsForm() {
    const admissionsForm = document.getElementById('admissionsForm');
    
    if (!admissionsForm) return;
    
    // Add custom validation for date of birth
    const dobField = admissionsForm.querySelector('input[name="date_of_birth"]');
    if (dobField) {
        dobField.addEventListener('blur', function() {
            validateField(this);
            if (!isAgeEighteen(this.value)) {
                addFieldError(this, 'Student must be at least 18 years old');
            }
        });
    }
    
    // Handle file uploads
    const fileInputs = admissionsForm.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            validateFileUpload(this);
        });
    });
    
    // Form submission
    admissionsForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!validateForm(this)) {
            return;
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const formData = new FormData(this);
        
        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        
        try {
            const response = await fetch('<?php echo SITE_URL ?? ""; ?>api/admissions-form.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                showAlert(this, 'Your application has been submitted successfully. Application Number: ' + data.application_number, 'success');
                this.reset();
            } else {
                showAlert(this, data.message || 'An error occurred. Please try again.', 'error');
            }
        } catch (error) {
            showAlert(this, 'An error occurred. Please try again later.', 'error');
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

/**
 * Validate file upload
 * @param {Element} input - File input element
 */
function validateFileUpload(input) {
    const file = input.files[0];
    const maxSize = 5242880; // 5MB
    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    
    removeFieldError(input);
    
    if (!file) return;
    
    // Check file size
    if (file.size > maxSize) {
        addFieldError(input, 'File size must not exceed 5MB');
        return;
    }
    
    // Check file type
    if (!allowedTypes.includes(file.type)) {
        addFieldError(input, 'Only PDF, JPG, and PNG files are allowed');
        return;
    }
}

/**
 * Show alert message in form
 * @param {Element} form - Form element
 * @param {string} message - Message text
 * @param {string} type - Alert type (success, error, warning, info)
 */
function showAlert(form, message, type = 'info') {
    // Remove existing alert
    const existingAlert = form.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Create alert
    const alert = document.createElement('div');
    alert.className = 'alert alert-' + type;
    alert.innerHTML = message;
    
    // Insert at top of form
    form.insertBefore(alert, form.firstChild);
    
    // Auto-remove success alerts after 5 seconds
    if (type === 'success') {
        setTimeout(() => {
            alert.style.animation = 'fadeOut 0.5s ease-out forwards';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    }
}

/**
 * Clear form errors
 * @param {Element} form - Form element
 */
function clearFormErrors(form) {
    form.querySelectorAll('.form-error').forEach(error => {
        error.remove();
    });
    
    form.querySelectorAll('.error').forEach(field => {
        field.classList.remove('error');
    });
}

/**
 * Reset form to initial state
 * @param {Element} form - Form element
 */
function resetForm(form) {
    form.reset();
    clearFormErrors(form);
}

// Expose validation functions to window
window.formValidation = {
    validateField,
    validateForm,
    validateFileUpload,
    isValidEmail,
    isValidPhone,
    isValidDate,
    isAgeEighteen,
    showAlert,
    clearFormErrors,
    resetForm
};

console.log('Forms JS loaded');
