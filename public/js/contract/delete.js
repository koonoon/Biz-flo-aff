document.addEventListener('DOMContentLoaded', function () {
  const openBtn    = document.getElementById('btnOpenContractDeleteModal');
  const confirmBtn = document.getElementById('btnConfirmContractDelete');
  const form       = document.getElementById('formDeleteContracts');

  if (!openBtn || !confirmBtn || !form) return;

  // 삭제 버튼 → 확인 모달 열기
  openBtn.addEventListener('click', function () {
    const checked = document.querySelectorAll('tbody.edit-mode input[name="delete_ids[]"]:checked');
    if (checked.length === 0) { alert('삭제할 계약을 선택하세요.'); return; }
    $('#modalContractDeleteConfirm').modal('show');
  });

  // 확인 → 폼 제출
  confirmBtn.addEventListener('click', function () {
    const fd = new FormData(form);
    console.log('company_id:', fd.get('company_id'));
    console.log('delete_ids[]:', fd.getAll('delete_ids[]')); // 배열로 값 확인용

    confirmBtn.disabled = true;
    if (typeof form.requestSubmit === 'function') form.requestSubmit();
    else form.submit();
  });

  // 리다이렉트 후 성공/에러 메시지 모달 표시
  const wrap = document.querySelector('.br-pagebody');
  if (wrap) {
    const msg = (wrap.dataset.deleteResult || wrap.dataset.saveResult || '').trim();
    if (msg) {
      const msgEl = document.getElementById('resultModalMsg');
      if (msgEl) msgEl.textContent = msg;
      $('#resultModal').modal('show');
    }
  }
});
