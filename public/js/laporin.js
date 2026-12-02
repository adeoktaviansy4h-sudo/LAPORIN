// LAPORIN - JavaScript sederhana
document.addEventListener('DOMContentLoaded', function () {

  // 1. Buka/tutup sidebar di HP
  var sidebar = document.getElementById('sidebar');
  var toggle = document.getElementById('sidebarToggle');
  if (toggle && sidebar) {
    toggle.addEventListener('click', function () { sidebar.classList.toggle('open'); });
    var backdrop = document.querySelector('.sidebar-backdrop');
    if (backdrop) backdrop.addEventListener('click', function () { sidebar.classList.remove('open'); });
  }

  // 2. Pencarian tabel: <input data-search="#idTabel">
  document.querySelectorAll('[data-search]').forEach(function (input) {
    var table = document.querySelector(input.dataset.search);
    if (!table) return;
    input.addEventListener('input', function () {
      var kata = input.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(kata) ? '' : 'none';
      });
    });
  });

  // 3. Preview gambar: <input type="file" data-preview="#idImg">
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var img = document.querySelector(input.dataset.preview);
      var file = input.files[0];
      if (!img || !file) return;
      img.src = URL.createObjectURL(file);
      img.style.display = 'block';
    });
  });

  // 4. Konfirmasi sebelum hapus: <form data-confirm="Pesan">
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
  });
});
