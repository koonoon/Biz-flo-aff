document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleSearchFilter');
    const searchArea = document.getElementById('searchFilterArea');
    const icon = toggleBtn.querySelector('i');

    toggleBtn.addEventListener('click', function () {
      if (searchArea.style.display === 'none') {
        searchArea.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
      } else {
        searchArea.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
      }
    });

     const resetBtn = document.getElementById('btnResetFilters');
      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          const resetUrl = resetBtn.dataset.resetUrl;
          if (resetUrl) {
            window.location.href = resetUrl;
          }
        });
      }
  });