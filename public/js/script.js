// Lightweight UX enhancements for the semester project UI.
document.addEventListener('DOMContentLoaded', function () {
    // Auto-dismiss flash messages after a delay (longer for errors).
    var flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function (el) {
        var delay = el.classList.contains('error') ? 8000 : 4500;
        setTimeout(function () {
            el.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(function () {
                if (el.parentNode) {
                    el.parentNode.removeChild(el);
                }
            }, 350);
        }, delay);
    });

    // Confirm destructive-looking actions.
    var removeForms = document.querySelectorAll('form.remove-form');
    removeForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Remove this item from cart?')) {
                event.preventDefault();
            }
        });
    });

    var deleteForms = document.querySelectorAll('form.delete-form');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Are you sure you want to delete this book? This action cannot be undone.')) {
                event.preventDefault();
            }
        });
    });

    var logoutLinks = document.querySelectorAll('a[href*="action=logout"]');
    logoutLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (!window.confirm('Log out from admin panel?')) {
                event.preventDefault();
            }
        });
    });

    // Add loading states to forms
    var formsWithLoading = document.querySelectorAll('form.needs-loading, form.add-to-cart-form, form.checkout-form, form.add-book-form');
    formsWithLoading.forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                var originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

                // Re-enable after 10 seconds as a fallback
                setTimeout(function () {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }, 10000);
            }
        });
    });
});
