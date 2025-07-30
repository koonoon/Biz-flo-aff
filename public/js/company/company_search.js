document.addEventListener('DOMContentLoaded', function () {
  // 🔍 검색 폼, 버튼, 결과 테이블
  const form = document.getElementById('resideSearchForm');
  const searchBtn = document.getElementById('btnSearchCompany');
  const tableWrapper = document.getElementById('companyTableWrapper');

  // 🔁 select 박스에 따라 placeholder 자동 변경
  const select = document.getElementById('searchTypeSelect');
  const input = document.getElementById('keywordInput');
  const placeholders = {
    'name_all': '이름을 입력해주세요.',
    'company_name': '사업자명을 입력해주세요.',
    'company_room': '룸호수를 입력해주세요.'
  };

  function updatePlaceholder() {
    const selected = select?.value;
    if (input && selected) {
      input.placeholder = placeholders[selected] || '';
    }
  }

  if (select && input) {
    updatePlaceholder();
    select.addEventListener('change', updatePlaceholder);
  }

  // 🔁 컬럼 설정 다시 적용
  function applyColumnSettings() {
    const hiddenCols = JSON.parse(localStorage.getItem('reside_column_settings') || '[]');

    document.querySelectorAll('th[data-col], td[data-col]').forEach(el => {
      const col = el.getAttribute('data-col');
      if (hiddenCols.includes(col)) {
        el.style.display = 'none';
      } else {
        el.style.display = '';
      }
    });
  }

  // 🔍 검색 버튼 클릭 이벤트
  if (form && searchBtn && tableWrapper) {
    searchBtn.addEventListener('click', function () {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData).toString();
      const url = form.getAttribute('action') + '?' + params;

      console.debug('[DEBUG] 검색 URL:', url);

      fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(response => {
        if (!response.ok) throw new Error('네트워크 오류');
        return response.text();
      })
      .then(html => {
        const parser = new DOMParser();
        const newDoc = parser.parseFromString(html, 'text/html');
        const newTable = newDoc.querySelector('#companyTableWrapper');

        if (newTable) {
          tableWrapper.innerHTML = newTable.innerHTML;

          // 🔁 컬럼 설정 재적용
          applyColumnSettings();
        }
      })
      .catch(error => {
        console.error('AJAX 검색 실패:', error);
      });
    });
  }

  // 🔁 페이지 로드시 컬럼 설정 초기 적용
  applyColumnSettings();
});
