// Blog Admin Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips, modals, etc.
    console.log('Admin panel loaded');
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        });
    }, 5000);
    
    // Confirm delete actions
    var deleteLinks = document.querySelectorAll('a[onclick*="confirm"]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
});

// TinyMCE initialization helper
function initTinyMCE(selector, options) {
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: selector,
            height: 400,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
            ...options
        });
    }
}

// Media library functions
// Note: openMediaLibrary() is defined in post create/edit views
// This function is kept here for compatibility but should be overridden by view-specific implementations

// Form validation helpers
function validateForm(formId) {
    var form = document.getElementById(formId);
    if (form) {
        form.addEventListener('submit', function(e) {
            var isValid = true;
            var requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    }
}
