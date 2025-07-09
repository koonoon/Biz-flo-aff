$(function(){
    'use strict';
});

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('floatingPasswordInput');
    const toggleBtn = document.getElementById('togglePassword');

    toggleBtn.addEventListener('click', function() {
        const icon = toggleBtn.querySelector('i');
        if (icon.classList.contains('fa-eye-slash')) {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });
});
