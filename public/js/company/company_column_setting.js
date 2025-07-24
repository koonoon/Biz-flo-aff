document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('.column-toggle');
  const table = document.querySelector('table');

  function applyColumns() {
    const activeColumns = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.dataset.column);

    const ths = table.querySelectorAll('thead th');
    const rows = table.querySelectorAll('tbody tr');

    ths.forEach((th, i) => {
      const colKey = th.getAttribute('data-col');
      const visible = activeColumns.includes(colKey);
      th.style.display = visible ? '' : 'none';

      rows.forEach(row => {
        const td = row.children[i];
        if (td) td.style.display = visible ? '' : 'none';
      });
    });
  }

  // 버튼 클릭 시 적용
  document.getElementById('applyColumns').addEventListener('click', function () {
    applyColumns();
    $('#columnSettingsModal').modal('hide');
  });

  // 기본값 재설정
  document.getElementById('resetColumns').addEventListener('click', function () {
    const defaultChecked = [
      'company_room', 'company_name', 'contract_type',
      'start_contract', 'end_contract', 'company_status', 'detail'
    ];

    checkboxes.forEach(cb => {
      cb.checked = defaultChecked.includes(cb.dataset.column);
    });

    applyColumns(); // 즉시 반영
  });
  // ✅ 초기 페이지 로드시 한 번 실행
  applyColumns();
});
