document.addEventListener('DOMContentLoaded', function () {
  $(document).on('shown.bs.modal', '#modalRegister', function () {
    document.querySelectorAll('.section-toggle').forEach(header => {
      header.addEventListener('click', function () {
        const target = document.querySelector(this.dataset.target);
        const icon = this.querySelector('.toggle-icon');

        if (!target || !icon) return;

        if (target.classList.contains('collapsed')) {
          target.classList.remove('collapsed');
          icon.classList.remove('fa-angle-down');
          icon.classList.add('fa-angle-up');
        } else {
          target.classList.add('collapsed');
          icon.classList.remove('fa-angle-up');
          icon.classList.add('fa-angle-down');
        }
      });
    });
  });
});
