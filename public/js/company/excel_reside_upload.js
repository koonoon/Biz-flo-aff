document.addEventListener('DOMContentLoaded', function () {
  const btnResideExcel = document.querySelector('.reside_excel');
  if (btnResideExcel) {
    btnResideExcel.addEventListener('click', function () {
      $('#modalExcelUploadReside').modal('show');
    });
  }

  const dropZone = document.getElementById('dropZoneReside');
  const fileInput = document.getElementById('excelFileReside');
  const fileName = document.getElementById('fileNameReside');

  if (dropZone && fileInput && fileName) {
    dropZone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function () {
      fileName.textContent = this.files[0] ? this.files[0].name : '선택된 파일 없음';
    });

    dropZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      dropZone.classList.add('bg-light');
    });

    dropZone.addEventListener('dragleave', function (e) {
      e.preventDefault();
      dropZone.classList.remove('bg-light');
    });

    dropZone.addEventListener('drop', function (e) {
      e.preventDefault();
      dropZone.classList.remove('bg-light');
      if (e.dataTransfer.files.length > 0) {
        fileInput.files = e.dataTransfer.files;
        fileName.textContent = e.dataTransfer.files[0].name;
      }
    });
  }

  const resultEl = document.getElementById('excelResult');
  if (!resultEl) return;

  const status = resultEl.dataset.status;

  if (status === 'success') {
    const count = resultEl.dataset.count || 0;
    const countEl = document.getElementById('excelSuccessCount');
    if (countEl) countEl.textContent = count;
    $('#modalExcelSuccess').modal('show');
  }

  else if (status === 'excel_error') {
    const rowsCompany = JSON.parse(resultEl.dataset.rowsCompany || '[]');
    const rowsContract = JSON.parse(resultEl.dataset.rowsContract || '[]');
    const rows = [];

    rowsCompany.forEach(e => { if (e.row) rows.push(e.row); });
    rowsContract.forEach(e => { if (e.row) rows.push(e.row); });

    const uniqueSorted = [...new Set(rows)].sort((a, b) => a - b);

    const textArea = document.getElementById('excelDataErrorRows');
    if (textArea) textArea.value = uniqueSorted.join(', ');

    $('#modalExcelDataError').modal('show');
  }

  else if (status === 'system_error') {
    const msg = resultEl.dataset.message || '파일 처리 중 알 수 없는 오류가 발생했습니다.';
    const errorMsgEl = document.getElementById('excelSystemErrorMsg');
    if (errorMsgEl) errorMsgEl.textContent = msg;

    $('#modalExcelSystemError').modal('show');
  }
  const uploadForm = document.getElementById('excelUploadFormReside');
    if (uploadForm) {
    uploadForm.addEventListener('submit', function () {
        $('#modalLoading').modal('show');
    });
    }
});
