$(function(){
    'use strict';

    $('#registerform').parsley().on('form:validate', function() {
        // 기존 커스텀 메시지 제거
        $('.custom-error').remove();
    });

});

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    const usernameInput = document.getElementsByName('username')[0];
    const passwordInput = document.getElementsByName('password')[0];
    const passwordConfirmInput = document.getElementsByName('password_confirm')[0];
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

    // 아이디 중복 확인 버튼 클릭 이벤트 핸들러
    const checkDuplicateBtn = document.getElementById('checkDuplicateBtn');
    checkDuplicateBtn.addEventListener('click', function() {
        const username = usernameInput.value.trim();
        // 아이디 입력값이 비어있는지 확인
        if (username === '') {
            parsleyMsg(usernameInput, '아이디를 입력해 주세요.');
            usernameInput.focus();
            return;
        }
        if (username.length < 6 || username.length > 15) {
            parsleyMsg(usernameInput, '아이디는 6자 이상 15자 이하로 입력해 주세요.');
            usernameInput.focus();
            return;
        }

        // AJAX 요청을 통해 아이디 중복 확인
        fetch('/auth/check-duplicate-username', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="csrf_bizflo_name"]').getAttribute('value')
            },
            body: JSON.stringify({ username: username })
        })
        .then(response => response.json())
        .then(data => {
            if (!data || typeof data !== 'object') {
                parsleyMsg(usernameInput, '서버 응답이 올바르지 않습니다. 나중에 다시 시도해 주세요.');
                usernameInput.focus();
                return;
            }
            if (data.error) {
                parsleyMsg(usernameInput, data.error);
                usernameInput.focus();
                return;
            }
            if (data.exists) {
                parsleyMsg(usernameInput, '이미 사용 중인 아이디입니다.');
                usernameInput.focus();
            } else {
                parsleyMsg(usernameInput, '사용 가능한 아이디입니다.', 'success');
            }
            document.querySelector('input[name="csrf_bizflo_name"]').setAttribute('value', data.csrfToken); // CSRF 토큰 업데이트
        })
        .catch(error => {
            console.error('Error:', error);
            alertMsg('아이디 중복 확인에 실패했습니다. 나중에 다시 시도해 주세요.');
        });
    });

    // 폼 제출 이벤트 핸들러
    form.addEventListener('submit', function(event) {

        // 아이디 유효성 검사
        if (usernameInput.value.length < 6 || usernameInput.value.length > 15) {
            event.preventDefault(); // 폼 제출 방지
            parsleyMsg(usernameInput, '아이디는 6자 이상 15자 이하로 입력해 주세요.');
            usernameInput.focus(); // 아이디 입력란에 포커스
            return;
        }

        // 비밀번호와 비밀번호 확인이 일치하는지 확인
        if (passwordInput.value !== passwordConfirmInput.value) {
            event.preventDefault(); // 폼 제출 방지
            parsleyMsg(passwordConfirmInput, '비밀번호와 비밀번호 확인이 일치하지 않습니다.');
            passwordConfirmInput.focus(); // 비밀번호 확인 입력란에 포커스
            return;
        }
    });
});
