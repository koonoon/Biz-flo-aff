document.addEventListener('DOMContentLoaded', function () {
  // 🔹 등록 성공 flash 메시지 확인 후 성공 모달 띄우기
  const body = document.querySelector('body');
  console.log('body dataset:', body?.dataset);
  if (body && body.dataset.registerSuccess === "1") {
    const successModal = document.getElementById('modalRegisterSuccess');
    if (successModal) {
      $('#modalRegisterSuccess').modal('show');
    }
  }

  // 🔹 모달 열린 후 초기화 작업
  $(document).on('shown.bs.modal', '#modalRegister', function () {
    // ✅ 섹션 토글 바인딩
    document.querySelectorAll('.section-toggle').forEach(header => {
      header.addEventListener('click', function () {
        const target = document.querySelector(this.dataset.target);
        const icon = this.querySelector('.toggle-icon');
        if (!target || !icon) return;

        if (target.classList.contains('collapsed')) {
          target.classList.remove('collapsed');
          icon.classList.remove('fa-angle-down');
          icon.classList.add('fa-angle-up');
        } else {
          target.classList.add('collapsed');
          icon.classList.remove('fa-angle-up');
          icon.classList.add('fa-angle-down');
        }
      });
    });

    // ✅ 계약일 계산 함수 실행
    if (typeof initContractDateEvents === 'function') {
      initContractDateEvents();
    }

    // ✅ "취소" 버튼 클릭 시 확인 모달 표시
    const cancelBtn = document.getElementById('btnCancel');
    if (cancelBtn) {
      cancelBtn.addEventListener('click', function () {
        $('#modalCancelConfirm').modal('show');
      });
    }
  });

  // ✅ "아니오" 클릭 시 등록 모달 다시 열기
  const btnCancelNo = document.getElementById('confirmCancel'); // "아니오" 버튼 ID
  if (btnCancelNo) {
    btnCancelNo.addEventListener('click', function () {
      $('#modalCancelConfirm').modal('hide');
      setTimeout(() => {
        $('#modalRegister').modal('show');
      }, 300); // 모달 전환 자연스럽게
    });
  }
});
