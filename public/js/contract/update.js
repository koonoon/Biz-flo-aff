document.addEventListener('DOMContentLoaded', function () {
  
  const statusSelect = document.getElementById('companyStatusSelect');
  const statusAlertModal = $('#statusAlertModal');
  const statusAlertMessage = document.getElementById('statusAlertMessage');
  const form = document.getElementById('formReContract'); // ✅ 변경


  

  statusSelect?.addEventListener('change', function () {
    if (this.value === '3') {
        $('#modalReContract').modal('show');
    }
    });

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const submitBtn = form.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      submitBtn.textContent = '저장 중...';

      const formData = new FormData(form);

      fetch('/contract/register', {
        method: 'POST',
        body: formData,
      })
        .then(res => res.json())
        .then(data => {
          console.log('[응답 결과]', data);
          if (data.status === 'success') {
            $('#modalSuccessRegisterContract').modal('show');
            $('#modalReContract').modal('hide');
          } else {
            console.error('[등록 실패]', data);
            alert(data.message || '등록에 실패했습니다.');
          }
        })
        .catch(err => {
          console.error(err);
          alert('서버 오류가 발생했습니다.');
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = '저장';
        });
    });
  }

  document.getElementById('btnSuccessRegConfirm')?.addEventListener('click', function () {
  $('#modalSuccessRegisterContract').modal('hide');
  location.reload(); // ✅ 확인 버튼 클릭 시 새로고침
});
});
