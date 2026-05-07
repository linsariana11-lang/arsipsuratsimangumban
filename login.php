// main.js — Sistem Informasi Pengarsipan Surat Kantor Camat Simangumban

document.addEventListener('DOMContentLoaded', function () {

  // Auto-dismiss alerts after 5 seconds
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(function () { alert.remove(); }, 500);
    }, 5000);
  });

  // Confirm before delete (backup for non-inline onclick)
  document.querySelectorAll('a[href*="hapus="]').forEach(function (link) {
    if (!link.getAttribute('onclick')) {
      link.addEventListener('click', function (e) {
        if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
      });
    }
  });

  // File input label update
  document.querySelectorAll('input[type="file"]').forEach(function (input) {
    input.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const sizeKB = (file.size / 1024).toFixed(1);
        const info = document.createElement('small');
        info.style.color = 'var(--success)';
        info.textContent = '✅ File dipilih: ' + file.name + ' (' + sizeKB + ' KB)';
        const existing = this.parentNode.querySelector('.file-info');
        if (existing) existing.remove();
        info.classList.add('file-info');
        this.parentNode.appendChild(info);
      }
    });
  });

});
