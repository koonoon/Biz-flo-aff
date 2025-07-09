$(function(){
    'use strict';
});

document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('floatingPasswordInput');
    const passwordConfirmInput = document.getElementById('floatingPasswordConfirmInput');
    const toggleBtn = document.getElementById('togglePassword');
    const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');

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

    toggleBtnConfirm.addEventListener('click', function() {
        const icon = toggleBtnConfirm.querySelector('i');
        if (icon.classList.contains('fa-eye-slash')) {
            passwordConfirmInput.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            passwordConfirmInput.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    });
});
