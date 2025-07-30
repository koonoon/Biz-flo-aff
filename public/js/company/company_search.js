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
  
  // ✅ AJAX 검색 기능 추가
  const form = document.getElementById('virtualSearchForm');
  const searchBtn = document.getElementById('btnSearchCompany');
  const tableWrapper = document.getElementById('companyTableWrapper');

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

document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('keywordInput');
  const clearBtn = document.getElementById('clearBtn');
  const select = document.getElementById('searchTypeSelect');

  const placeholders = {
    'name_all': '이름을 입력해주세요.',
    'company_name': '사업자명을 입력해주세요.',
    'company_room': '룸호수를 입력해주세요.'
  };

  // ✅ 선택된 셀렉트 값에 따라 placeholder 변경
  function updatePlaceholder() {
    const selected = select?.value;
    if (input && selected) {
      input.placeholder = placeholders[selected] || '';
    }
  }

  // ✅ X 버튼 클릭 시 input 비우고 placeholder 재설정
  clearBtn.addEventListener('click', function () {
    input.value = '';
    updatePlaceholder();
    input.focus(); // UX: 커서 다시 인풋에 넣어줌
  });

  // ✅ 셀렉트가 변경되면 placeholder도 바로 반영
  select?.addEventListener('change', updatePlaceholder);

  // ✅ 페이지 처음 로드 시에도 placeholder 반영
  updatePlaceholder();
});
