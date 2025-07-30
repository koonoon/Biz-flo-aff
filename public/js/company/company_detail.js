document.addEventListener('DOMContentLoaded', function () {
  const result = document.querySelector('.br-pagebody')?.dataset.saveResult;

  if (result === 'success') {
    $('#saveSuccessModal').modal('show');
  } else if (result === 'fail') {
    $('#saveErrorModal').modal('show');
  }

  // ✅ 정보수정 버튼 → 저장/취소 버튼 전환 및 전체 섹션 토글
  const btnEdit = document.getElementById('btnEditCompany');
  const btnSave = document.getElementById('btnSaveCompany');
  const btnCancel = document.getElementById('btnCancelEdit');

  const viewModes = document.querySelectorAll('.view-mode');
  const editModes = document.querySelectorAll('.edit-mode');

  if (btnEdit) {
    btnEdit.addEventListener('click', function () {
      viewModes.forEach(el => el.classList.add('d-none'));
      editModes.forEach(el => el.classList.remove('d-none'));

      btnEdit.classList.add('d-none');
      btnSave.classList.remove('d-none');
      btnCancel.classList.remove('d-none');
    });
  }

  if (btnCancel) {
    btnCancel.addEventListener('click', function () {
      viewModes.forEach(el => el.classList.remove('d-none'));
      editModes.forEach(el => el.classList.add('d-none'));

      btnEdit.classList.remove('d-none');
      btnSave.classList.add('d-none');
      btnCancel.classList.add('d-none');
    });
  }

  if (btnSave) {
    btnSave.addEventListener('click', function () {
      const form = document.getElementById('formUpdateCompany');
      if (form) {
        form.submit(); // ✅ 폼 제출
      } else {
        alert('폼을 찾을 수 없습니다.');
      }
    });
  }

  // ✅ 계약 ID 클릭 시 수정 모달 열기
  document.querySelectorAll('.open-edit-contract').forEach(el => {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      const contractId = this.dataset.contractId;
      $('#modalEditContract').modal('show');
    });
  });

  // ✅ 계약서 다운로드 버튼
  document.querySelectorAll('.btn-contract-download').forEach(btn => {
    btn.addEventListener('click', function () {
      const file = this.dataset.file;
      if (file) {
        window.open(file, '_blank');
      } else {
        alert('첨부된 계약서가 없습니다.');
      }
    });
  });

  // ✅ 담당자 추가 기능
  let managerIndex = document.querySelectorAll('#managerArea .manager-item').length;

  document.querySelectorAll('.add-manager').forEach(addBtn => {
    addBtn.addEventListener('click', function () {
      const managerArea = this.closest('.card').querySelector('#managerArea');
      if (!managerArea) return;

      const item = document.createElement('div');
      item.classList.add('manager-item', 'mb-4');
      item.innerHTML = `
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">담당자명</label>
          <div class="col-sm-9">
            <input type="text" name="costaff_name_${managerIndex}" class="form-control" placeholder="담당자명을 입력해주세요.">
          </div>
        </div>
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">이메일</label>
          <div class="col-sm-9">
            <input type="email" name="costaff_email_${managerIndex}" class="form-control" placeholder="이메일을 입력해주세요.">
          </div>
        </div>
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">휴대폰</label>
          <div class="col-sm-9">
            <input type="text" name="costaff_mobile_${managerIndex}" class="form-control" placeholder="휴대폰 번호를 입력해주세요.">
          </div>
        </div>
        <span class="tx-danger tx-13 remove-manager ms-3" role="button">담당자 삭제</span>
      `;

      managerArea.appendChild(item);
      managerIndex++;
    });
  });

  // ✅ 담당자 삭제 기능
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-manager')) {
      const targetItem = e.target.closest('.manager-item');
      if (targetItem) targetItem.remove();
    }
  });
  const contractTypeSelect = document.querySelector('select[name="contract_type"]');
  if (contractTypeSelect) {
    contractTypeSelect.addEventListener('change', function () {
      if (this.value === '3') {
        $('#modalContractExtendReside').modal('show');
      }
    });
  }
});
