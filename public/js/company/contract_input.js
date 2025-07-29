document.addEventListener('DOMContentLoaded', function () {
  const extendBtn = document.getElementById('btnExtendContract');
  const confirmExtendBtn = document.getElementById('btnConfirmExtend');
  const registerBtn = document.getElementById('btnSubmitContract');
  const form = document.getElementById('formRegisterContract');

  // [1] 연장 버튼 클릭 → 확인 모달 표시
  extendBtn?.addEventListener('click', function () {
    $('#modalConfirmExtend').modal('show');
  });

  // [2] 확인 클릭 → 등록 모달 열기
  confirmExtendBtn?.addEventListener('click', function () {
    $('#modalConfirmExtend').modal('hide');
    $('#modalRegisterContract').modal('show');
  });

  // [3] 계약 시작일/만료일 → 계약 기간 자동 계산
  const startInput = form.querySelector('[name="start_contract"]');
  const endInput = form.querySelector('[name="end_contract"]');
  const periodInput = form.querySelector('[name="contract_period"]');

  [startInput, endInput].forEach(input => {
    input.addEventListener('change', () => {
      const start = new Date(startInput.value);
      const end = new Date(endInput.value);

      if (start && end && end > start) {
        const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        periodInput.value = diff;
      } else {
        periodInput.value = '';
      }
    });
  });

  // [4] 등록 버튼 클릭 시 유효성 검사 + AJAX 요청
  registerBtn?.addEventListener('click', function (e) {
    e.preventDefault();

    const requiredFields = form.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
      if (!field.value.trim()) {
        field.classList.add('is-invalid');
        valid = false;
      } else {
        field.classList.remove('is-invalid');
      }
    });

    if (!valid) {
      alert('필수 항목을 입력해주세요.');
      return;
    }

    const formData = new FormData(form);

    fetch('/contract/register', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        $('#modalRegisterContract').modal('hide');
        $('#modalSuccessRegisterContract').modal('show'); // ✅ 등록 성공 모달 띄우기

        // 확인 버튼 클릭 시 이동
        // 버튼에 중복 등록 방지 → 먼저 제거하고 다시 등록
        const confirmBtn = document.getElementById('btnSuccessRegConfirm');
        const newBtn = confirmBtn.cloneNode(true); // 복사
        confirmBtn.parentNode.replaceChild(newBtn, confirmBtn);

        newBtn.addEventListener('click', function () {
          window.location.href = `/company/detail/${data.company_id}`;
        });
      } else {
        alert('등록에 실패했습니다.');
      }
    })
    .catch(err => {
      console.error('등록 오류:', err);
      alert('오류가 발생했습니다.');
    });
  });
  // [5] 계약 등록 모달 → 취소 클릭 시 확인 모달 열기
  document.getElementById('btnRegisterCancel')?.addEventListener('click', function () {
    $('#modalConfirmRegisterCancel').modal('show');
  });

  // [6] 확인 클릭 → 등록 모달 닫기
  document.getElementById('btnRegisterCancelConfirm')?.addEventListener('click', function () {
    $('#modalConfirmRegisterCancel').modal('hide');
    $('#modalRegisterContract').modal('hide');
  });

  // [7] 취소 클릭 → 등록 모달 유지
  document.getElementById('btnRegisterCancelDismiss')?.addEventListener('click', function () {
    $('#modalConfirmRegisterCancel').modal('hide');
    $('#modalRegisterContract').modal('show');
  });
});
