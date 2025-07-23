document.addEventListener('DOMContentLoaded', function () {
  const result = document.querySelector('.br-pagebody')?.dataset.saveResult;

  if (result === 'success') {
    $('#saveSuccessModal').modal('show');
  } else if (result === 'fail') {
    $('#saveErrorModal').modal('show');
  }

  // ✅ 계약 ID 클릭 시 수정 모달 열기
  document.querySelectorAll('.open-edit-contract').forEach(el => {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      const contractId = this.dataset.contractId;

      // 🔹 Ajax 로드 등 추후 확장 가능
      $('#modalEditContract').modal('show');
    });
  });
});
