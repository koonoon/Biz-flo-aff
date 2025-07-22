document.addEventListener('DOMContentLoaded', function () {
  // 모달이 열린 후 실행
  $(document).on('shown.bs.modal', '#modalRegister', function () {
    const addBtn = document.querySelector('.add-manager');
    const managerArea = document.getElementById('managerArea');

    if (!addBtn || !managerArea) return;

    let managerIndex = document.querySelectorAll('.manager-item').length;

    addBtn.addEventListener('click', function () {
      const html = `
      <div class="manager-item mb-4">
        <div class="form-group row mb-2">
          <label class="col-sm-2 col-form-label tx-bold">담당자명</label>
          <div class="col-sm-10">
            <input type="text" name="costaff_name_${managerIndex}" class="form-control" placeholder="담당자명을 입력해주세요.">
          </div>
        </div>

        <div class="form-group row mb-2">
          <label class="col-sm-2 col-form-label tx-bold">이메일</label>
          <div class="col-sm-10">
            <input type="email" name="costaff_email_${managerIndex}" class="form-control" placeholder="이메일을 입력해주세요.">
          </div>
        </div>

        <div class="form-group row mb-2">
          <label class="col-sm-2 col-form-label tx-bold">휴대폰</label>
          <div class="col-sm-10 d-flex justify-content-between align-items-center">
            <input type="text" name="costaff_mobile_${managerIndex}" class="form-control" placeholder="휴대폰 번호를 입력해주세요.">
          </div>
        </div>

        <span class="tx-danger tx-13 remove-manager ms-3" role="button" style="cursor:pointer;">담당자 삭제</span>

       
      </div>
      `;
      managerArea.insertAdjacentHTML('beforeend', html);
      managerIndex++;
    });

    // 삭제 기능
    managerArea.addEventListener('click', function (e) {
      if (e.target.classList.contains('remove-manager')) {
        e.target.closest('.manager-item').remove();
      }
    });
  });
});
