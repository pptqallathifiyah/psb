(function () {
  // Cegah kirim ganda: nonaktifkan tombol submit setelah form dikirim.
  document.querySelectorAll('form[data-sekali]').forEach(function (f) {
    f.addEventListener('submit', function () {
      f.querySelectorAll('button[type=submit]').forEach(function (b) {
        b.disabled = true;
        b.dataset.teks = b.innerHTML;
        b.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
      });
    });
  });

  // Konfirmasi untuk aksi yang tidak bisa diulang.
  document.querySelectorAll('[data-konfirmasi]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!window.confirm(el.getAttribute('data-konfirmasi'))) e.preventDefault();
    });
  });

  // Tombol kirim di halaman review aktif hanya jika pernyataan dicentang.
  var cek = document.getElementById('pernyataan');
  var tombol = document.getElementById('btn-kirim');
  if (cek && tombol) {
    var sinkron = function () { tombol.disabled = !cek.checked; };
    cek.addEventListener('change', sinkron);
    sinkron();
  }
})();
