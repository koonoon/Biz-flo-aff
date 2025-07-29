document.addEventListener('DOMContentLoaded', function () {
  // 🔽 검색 영역 토글
  const toggleBtn = document.getElementById('toggleSearchFilter');
  const searchArea = document.getElementById('searchFilterArea');
  const icon = toggleBtn?.querySelector('i');

  if (toggleBtn && searchArea && icon) {
    toggleBtn.addEventListener('click', function () {
      const isHidden = searchArea.style.display === 'none' || getComputedStyle(searchArea).display === 'none';
      searchArea.style.display = isHidden ? 'block' : 'none';
      icon.classList.toggle('fa-chevron-up', isHidden);
      icon.classList.toggle('fa-chevron-down', !isHidden);
    });
  }

  // ♻️ 초기화 버튼 클릭 시 리셋
  const resetBtn = document.getElementById('btnResetFilters');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      const resetUrl = resetBtn.dataset.resetUrl;
      if (resetUrl) {
        window.location.href = resetUrl;
      }
    });
  }

  // 🪄 select 값에 따라 placeholder 동적으로 변경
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
    updatePlaceholder(); // 초기 실행
    select.addEventListener('change', updatePlaceholder);
  }

    // ✅ AJAX 검색 기능 추가
  const form = document.getElementById('virtualSearchForm');
  const searchBtn = document.getElementById('btnSearchCompany');
  const tableWrapper = document.getElementById('companyTableWrapper');

  if (form && searchBtn && tableWrapper) {
    searchBtn.addEventListener('click', function () {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData).toString();
      const url = form.getAttribute('action') + '?' + params;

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
        }
      })
      .catch(error => {
        console.error('AJAX 검색 실패:', error);
      });
    });
  }
});
