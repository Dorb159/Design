// Form Validation and Enhancement

document.addEventListener('DOMContentLoaded', function() {
    
    // Registration Form Validation
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        const fullnameInput = document.getElementById('fullname');
        const mobileInput = document.getElementById('mobile');
        const guardianInput = document.getElementById('guardian_name');
        const addressInput = document.getElementById('address');
        const submitBtn = document.getElementById('submitBtn');
        
        // Fullname validation (must contain comma)
        fullnameInput.addEventListener('blur', function() {
            const value = this.value.trim();
            const errorDiv = document.getElementById('fullname-error');
            
            if (value === '') {
                showError(this, errorDiv, 'Full name is required');
            } else if (value.indexOf(',') === -1) {
                showError(this, errorDiv, 'Please use format: Last Name, First Name Middle Name');
            } else {
                clearError(this, errorDiv);
            }
        });
        
        // Mobile number validation (10-11 digits)
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        mobileInput.addEventListener('blur', function() {
            const value = this.value.trim();
            const errorDiv = document.getElementById('mobile-error');
            
            if (value === '') {
                showError(this, errorDiv, 'Mobile number is required');
            } else if (!/^[0-9]{10,11}$/.test(value)) {
                showError(this, errorDiv, 'Mobile number must be 10-11 digits');
            } else {
                clearError(this, errorDiv);
            }
        });
        
        // Guardian name validation
        guardianInput.addEventListener('blur', function() {
            const value = this.value.trim();
            const errorDiv = document.getElementById('guardian-error');
            
            if (value === '') {
                showError(this, errorDiv, 'Guardian name is required');
            } else {
                clearError(this, errorDiv);
            }
        });
        
        // Address validation
        addressInput.addEventListener('blur', function() {
            const value = this.value.trim();
            const errorDiv = document.getElementById('address-error');
            
            if (value === '') {
                showError(this, errorDiv, 'Address is required');
            } else if (value.length < 10) {
                showError(this, errorDiv, 'Please provide a complete address');
            } else {
                clearError(this, errorDiv);
            }
        });
        
        // Form submission
        registrationForm.addEventListener('submit', function(e) {
            let hasError = false;
            
            // Validate all fields
            if (fullnameInput.value.trim() === '' || fullnameInput.value.indexOf(',') === -1) {
                showError(fullnameInput, document.getElementById('fullname-error'), 'Invalid full name format');
                hasError = true;
            }
            
            if (!/^[0-9]{10,11}$/.test(mobileInput.value.trim())) {
                showError(mobileInput, document.getElementById('mobile-error'), 'Invalid mobile number');
                hasError = true;
            }
            
            if (guardianInput.value.trim() === '') {
                showError(guardianInput, document.getElementById('guardian-error'), 'Guardian name is required');
                hasError = true;
            }
            
            if (addressInput.value.trim().length < 10) {
                showError(addressInput, document.getElementById('address-error'), 'Please provide complete address');
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                return false;
            }
            
            // Show loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
    }
    
    // Login Form Validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        const sidInput = document.getElementById('s_id');
        const passwordInput = document.getElementById('password');
        const submitBtn = document.getElementById('submitBtn');
        
        loginForm.addEventListener('submit', function(e) {
            let hasError = false;
            
            if (sidInput.value.trim() === '') {
                showError(sidInput, document.getElementById('sid-error'), 'Student ID is required');
                hasError = true;
            }
            
            if (passwordInput.value.trim() === '') {
                showError(passwordInput, document.getElementById('password-error'), 'Password is required');
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
                return false;
            }
            
            // Show loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });
    }
    
    // Helper functions
    function showError(input, errorDiv, message) {
        input.classList.add('error');
        errorDiv.textContent = message;
        errorDiv.classList.add('show');
    }
    
    function clearError(input, errorDiv) {
        input.classList.remove('error');
        errorDiv.textContent = '';
        errorDiv.classList.remove('show');
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 300);
        }, 5000);
    });
    
});
