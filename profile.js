document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-with-icon').querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Password strength indicator
    const passwordInput = document.getElementById('new_password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strengthBar = this.closest('.form-group').querySelector('.password-strength');
            const strength = calculatePasswordStrength(this.value);
            
            strengthBar.style.width = strength.percentage + '%';
            strengthBar.style.backgroundColor = strength.color;
        });
    }

    // Form validation
    document.querySelectorAll('.profile-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            
            // Check required fields
            this.querySelectorAll('[required]').forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add('error');
                } else {
                    input.classList.remove('error');
                }
            });
            
            // Additional validation for password change
            if (this.querySelector('[name="change_password"]')) {
                const newPass = this.querySelector('#new_password').value;
                const confirmPass = this.querySelector('#confirm_new_password').value;
                
                if (newPass !== confirmPass) {
                    valid = false;
                    alert('Les mots de passe ne correspondent pas');
                }
                
                if (newPass.length < 8) {
                    valid = false;
                    alert('Le mot de passe doit contenir au moins 8 caractères');
                }
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
    });
});

function calculatePasswordStrength(password) {
    let strength = 0;
    
    // Length
    strength += Math.min(5, password.length) * 5;
    
    // Contains numbers
    if (/\d/.test(password)) strength += 15;
    
    // Contains special chars
    if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 20;
    
    // Contains both cases
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 20;
    
    // Calculate percentage and color
    const percentage = Math.min(100, strength);
    let color = '#e63946'; // Red
    
    if (percentage > 60) color = '#f4a261'; // Orange
    if (percentage > 80) color = '#2a9d8f'; // Green
    
    return { percentage, color };
}

function getInitials(name) {
    return name.split(' ')
              .map(part => part[0])
              .join('')
              .toUpperCase()
              .substring(0, 2);
}