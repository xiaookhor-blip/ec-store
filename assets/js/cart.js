/**
 * Shopping Cart Related JavaScript
 * Cart interaction functionality
 */

// Real-time cart count update
function updateCartBadge() {
    // This function can be called after AJAX cart update
    // Currently cart uses page refresh, so this function is reserved
}

// Add to cart (if using AJAX)
function addToCartAjax(productId, quantity) {
    // Reserved AJAX add to cart functionality
    // Currently using form submission
    return false;
}

// Update cart quantity
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input, .quantity-input-small');
    
    quantityInputs.forEach(function(input) {
        // Limit quantity input
        input.addEventListener('change', function() {
            const value = parseInt(this.value);
            const max = this.getAttribute('max');
            
            if (isNaN(value) || value < 1) {
                this.value = 1;
            } else if (max && value > parseInt(max)) {
                this.value = max;
                alert('Quantity cannot exceed stock');
            }
        });
        
        // Keyboard input validation
        input.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                e.preventDefault();
            }
        });
    });
});

// Cart form validation before submission
document.addEventListener('DOMContentLoaded', function() {
    const cartForm = document.querySelector('.cart-form');
    
    if (cartForm) {
        cartForm.addEventListener('submit', function(e) {
            const quantities = this.querySelectorAll('input[name^="quantities"]');
            let hasError = false;
            
            quantities.forEach(function(input) {
                const value = parseInt(input.value);
                const max = parseInt(input.getAttribute('max'));
                
                if (isNaN(value) || value < 1) {
                    input.value = 1;
                }
                
                if (max && value > max) {
                    alert('Product "' + input.closest('tr').querySelector('.cart-item-name').textContent + '" quantity exceeds stock!');
                    hasError = true;
                }
            });
            
            if (hasError) {
                e.preventDefault();
            }
        });
    }
});

// Remove cart item confirmation
document.addEventListener('DOMContentLoaded', function() {
    const removeButtons = document.querySelectorAll('button[name="remove_item"]');
    
    removeButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to remove this item?')) {
                e.preventDefault();
                return false;
            }
        });
    });
});
