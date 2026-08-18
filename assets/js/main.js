/**
 * Main JavaScript File
 * General functionality and interactions
 */

// Mobile navigation toggle
document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (navToggle && navMenu && 
            !navToggle.contains(event.target) && 
            !navMenu.contains(event.target)) {
            navMenu.classList.remove('active');
        }
    });
});

// Form validation enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Number input validation
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
            
            if (this.max && this.value > this.max) {
                this.value = this.max;
            }
        });
    });
    
    // Price input formatting
    const priceInputs = document.querySelectorAll('input[name="price"]');
    priceInputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value) && value >= 0) {
                this.value = value.toFixed(2);
            }
        });
    });
});

// Image preview functionality (for product add/edit)
document.addEventListener('DOMContentLoaded', function() {
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Show preview if preview area exists
                    const preview = input.parentElement.querySelector('.image-preview');
                    if (preview) {
                        preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="max-width: 200px; margin-top: 1rem;">';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
});

// Auto-hide alert messages
document.addEventListener('DOMContentLoaded', function() {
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

// Image loading error handling (prevent flickering)
document.addEventListener('DOMContentLoaded', function() {
    // Create a simple placeholder image (using SVG data URI)
    const placeholderSVG = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+';
    
    // Handle all product image errors
    const productImages = document.querySelectorAll('.product-img, .product-image img, .product-image-large img, .cart-item-image img, .order-item-image img');
    
    productImages.forEach(function(img) {
        // Skip if image already has data URI placeholder
        if (img.src && img.src.includes('data:image')) {
            return;
        }
        
        // Mark if error has been handled
        let hasErrored = false;
        
        // Show placeholder background before image loads
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
        
        // Image loaded successfully
        img.addEventListener('load', function() {
            this.style.opacity = '1';
            hasErrored = false;
        });
        
        // Image loading failed
        img.addEventListener('error', function(e) {
            e.preventDefault();
            
            // If error already handled, don't process again (prevent loop)
            if (hasErrored) {
                return;
            }
            
            hasErrored = true;
            
            // Remove error listener to prevent re-triggering
            this.onerror = null;
            
            // Set placeholder image
            this.src = placeholderSVG;
            this.style.opacity = '1';
            this.style.backgroundColor = '#f8f9fa';
        });
        
        // If image already loaded (cached), show immediately
        if (img.complete && img.naturalHeight !== 0) {
            img.style.opacity = '1';
        }
    });
});

// Enhanced confirmation dialog
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to perform this action?');
}

// Real-time quantity input validation
function validateQuantity(input, maxStock) {
    const value = parseInt(input.value);
    if (isNaN(value) || value < 1) {
        input.value = 1;
        return 1;
    }
    if (maxStock && value > maxStock) {
        input.value = maxStock;
        alert('Quantity cannot exceed stock (' + maxStock + ')');
        return maxStock;
    }
    return value;
}
