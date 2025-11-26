 // Animasi untuk form
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk form container
    const formContainer = document.querySelector('.form-container');
    if (formContainer) {
        formContainer.style.opacity = '0';
        formContainer.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            formContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            formContainer.style.opacity = '1';
            formContainer.style.transform = 'translateY(0)';
        }, 100);
    }
    
    // Animasi untuk alert sukses
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        successAlert.addEventListener('animationend', function() {
            this.style.animation = 'pulse 2s infinite';
        });
    }
    
    // Validasi form tambahan
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const password = this.querySelector('input[type="password"]');
            if (password && password.value.length < 3) {
                alert('Password harus memiliki minimal 3 karakter!');
                e.preventDefault();
            }
        });
    });
});
