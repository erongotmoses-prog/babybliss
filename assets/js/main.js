// Update cart count
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    document.getElementById('cartCount').textContent = cart.length;
}

// Add to cart function
function addToCart(productId) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Check if product already in cart
    let existingItem = cart.find(item => item.id === productId);
    
    if(existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            quantity: 1,
            addedAt: new Date().toISOString()
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    
    // Show success message
    showNotification('Product added to cart!');
}

// Quick view function
function quickView(productId) {
    // In a real application, this would fetch product details via AJAX
    window.location.href = `product-detail.php?id=${productId}`;
}

// Show notification
function showNotification(message) {
    // Create notification element
    let notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: var(--mint-green);
        color: var(--dark-gray);
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: var(--shadow);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    // Add to cart buttons
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            // Get product ID from data attribute or parent element
            let productId = this.dataset.productId || this.closest('.product-card').dataset.productId;
            addToCart(productId);
        });
    });
    
    // Quantity selector
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            let input = this.parentElement.querySelector('.quantity-input');
            let currentValue = parseInt(input.value);
            
            if(this.classList.contains('plus')) {
                input.value = currentValue + 1;
            } else if(this.classList.contains('minus') && currentValue > 1) {
                input.value = currentValue - 1;
            }
        });
    });
    
    // Size selector
    document.querySelectorAll('.size-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.size-option').forEach(opt => {
                opt.style.backgroundColor = '';
            });
            this.style.backgroundColor = 'var(--lavender)';
        });
    });
    
    // Color selector
    document.querySelectorAll('.color-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.color-option').forEach(opt => {
                opt.style.backgroundColor = '';
            });
            this.style.backgroundColor = 'var(--lavender)';
        });
    });
    
    // Newsletter form submission
    document.querySelectorAll('.newsletter form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            let email = this.querySelector('input[type="email"]').value;
            showNotification('Thank you for subscribing!');
            this.reset();
        });
    });
});

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);