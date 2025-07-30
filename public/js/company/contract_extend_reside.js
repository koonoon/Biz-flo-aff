document.addEventListener('DOMContentLoaded', function () {
  const statusSelect = document.getElementById('companyStatusSelect');
  const statusAlertModal = $('#statusAlertModal');
  const statusAlertMessage = document.getElementById('statusAlertMessage');
  const form = document.getElementById('formReContract');

  // 연장 선택 시 모달 열기
  statusSelect?.addEventListener('change', function () {
    if (this.value === '3') {
      $('#modalContractExtendReside').modal('show');
    }
  });

  // 연장 계약 등록 요청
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
            $('#modalContractExtendReside').modal('hide');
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

  // 저장 성공 후 페이지 리로드
  document.getElementById('btnSuccessRegConfirm')?.addEventListener('click', function () {
    $('#modalSuccessRegisterContract').modal('hide');
    location.reload();
  });
});
