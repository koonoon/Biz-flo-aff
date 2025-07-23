document.addEventListener('DOMContentLoaded', function () {
  const cancelBtn = document.querySelector('#modalEditContract .btn-secondary');
  const updateBtn = document.querySelector('#btnContractUpdate');
  const contractForm = document.getElementById('formEditContract');
  const contractId = contractForm?.dataset.contractId;
  const companyId = contractForm?.dataset.companyId;

  // 1. 취소 버튼 클릭 → 확인 모달
  cancelBtn?.addEventListener('click', function () {
    $('#modalConfirmCancel').modal('show');
  });

  // 2. 진짜 취소 → 계약 수정 모달 닫기
  document.getElementById('btnCancelConfirm')?.addEventListener('click', function () {
    $('#modalConfirmCancel').modal('hide');
    $('#modalEditContract').modal('hide');
  });

  // 3. 정보 수정 클릭 → 필수값 체크 후 Ajax 제출
  updateBtn?.addEventListener('click', function (e) {
    e.preventDefault();

    const requiredFields = contractForm.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
      if (!field.value || field.value.trim() === '') {
        valid = false;
      }
    });

    if (!valid) {
      $('#modalValidationError').modal('show');
      return;
    }

    const formData = new FormData(contractForm);

    fetch(`/contract/update/${contractId}`, {
      method: 'POST',
      body: formData,
    })
      .then(res => {
        const contentType = res.headers.get("content-type");
        if (contentType && contentType.includes("application/json")) {
          return res.json();
        } else {
          throw new Error("JSON 응답이 아닙니다.");
        }
      })
      .then(data => {
        if (data.success) {
          $('#modalEditContract').modal('hide');
          $('#modalUpdateSuccess').modal('show');
        } else {
          $('#modalValidationError').modal('show');
        }
      })
      .catch(error => {
        console.error("Ajax 오류:", error);
        $('#modalValidationError').modal('show');
      });
  });

  // 4. 성공 확인 버튼 → 계약 상세 페이지로 이동
  document.getElementById('btnSuccessConfirm')?.addEventListener('click', function () {
    const companyId = document.getElementById('formEditContract')?.dataset.companyId;
    if (companyId) {
      window.location.href = `/company/virtual/detail/${companyId}`;
    } else {
      window.location.href = '/company/virtual';
    }
  });

  // ✅ 5. 계약 연장 버튼 클릭 → 연장 확인 모달 띄우기
  const extendBtn = document.getElementById('btnExtendContract');
  extendBtn?.addEventListener('click', function () {
    $('#modalContractExtendConfirm').modal('show');
  });

  // ✅ 6. 계약 연장 확인 → 연장 페이지 이동
  document.getElementById('btnConfirmExtend')?.addEventListener('click', function () {
    $('#modalContractExtendConfirm').modal('hide');           // 확인 모달 닫기
    setTimeout(() => {
    $('#modalRegisterContract').modal('show');
  }, 400);
  });
});
