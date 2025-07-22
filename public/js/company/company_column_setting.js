document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('.column-toggle');
  const table = document.querySelector('table');

  // 적용 버튼 클릭
  document.getElementById('applyColumns').addEventListener('click', function () {
    const activeColumns = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.dataset.column);

    // 테이블 헤더 및 행 숨김 처리
    const ths = table.querySelectorAll('thead th');
    const rows = table.querySelectorAll('tbody tr');

    ths.forEach((th, i) => {
      const colText = th.innerText.trim();
      if (activeColumns.includes(colText)) {
        th.style.display = '';
        rows.forEach(row => row.children[i].style.display = '');
      } else {
        th.style.display = 'none';
        rows.forEach(row => row.children[i].style.display = 'none');
      }
    });

    $('#columnSettingsModal').modal('hide');
  });

  // 기본값 재설정
  document.getElementById('resetColumns').addEventListener('click', function () {
    checkboxes.forEach(cb => cb.checked = true);
  });
});
