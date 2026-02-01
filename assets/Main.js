/**
 * Main JavaScript File
 * Task 2: Client-side enhancements
 */

document.addEventListener("DOMContentLoaded", function() {
    
    // Auto-hide flash messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // Confirm delete actions
    const deleteLinks = document.querySelectorAll('a[href*="delete.php"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const confirmed = confirm('⚠️ Are you sure you want to delete this product?\n\nThis action cannot be undone.');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });
    
    // Form validation enhancement
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const priceInput = form.querySelector('input[name="price"]');
            const quantityInput = form.querySelector('input[name="quantity"]');
            
            if (priceInput && parseFloat(priceInput.value) <= 0) {
                alert('❌ Price must be greater than 0');
                e.preventDefault();
                priceInput.focus();
                return false;
            }
            
            if (quantityInput && parseInt(quantityInput.value) < 0) {
                alert('❌ Quantity cannot be negative');
                e.preventDefault();
                quantityInput.focus();
                return false;
            }
        });
    });
});