(function () {
  const $ = (s, c = document) => c.querySelector(s);

  // sidebar mobile
  const side = $('.side'), burger = $('.burger');
  if (burger) burger.addEventListener('click', () => side.classList.toggle('open'));

  // DataTables
  if (window.jQuery && $('#tbl')) {
    new DataTable('#tbl', {
      pageLength: 8, lengthMenu: [5, 8, 15, 30], order: [[1, 'desc']],
      columnDefs: [{ orderable: false, targets: [0, -1] }],
      language: {
        search: 'Cari:', lengthMenu: 'Tampil _MENU_ data',
        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data', infoEmpty: 'Belum ada data',
        zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada data',
        paginate: { first: '«', last: '»', next: '›', previous: '‹' }
      }
    });
  }

  // modal hapus
  const modal = $('#hapusModal');
  if (modal) modal.addEventListener('show.bs.modal', e => {
    const b = e.relatedTarget;
    $('#hapusNama').textContent = b.dataset.nama;
    $('#hapusForm').action = b.dataset.url;
  });

  // preview gambar + drag
  const drop = $('.drop');
  if (drop) {
    const inp = $('input[type=file]', drop), img = $('img', drop);
    inp.addEventListener('change', () => {
      const f = inp.files[0]; if (!f) return;
      img.src = URL.createObjectURL(f); drop.classList.add('has');
    });
    ['dragenter', 'dragover'].forEach(t => drop.addEventListener(t, () => drop.classList.add('over')));
    ['dragleave', 'drop'].forEach(t => drop.addEventListener(t, () => drop.classList.remove('over')));
  }

  // sinkron color picker <-> hex
  const pick = $('#pick'), hex = $('#kode_warna');
  if (pick && hex) {
    pick.addEventListener('input', () => hex.value = pick.value.toUpperCase());
    hex.addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test(hex.value)) pick.value = hex.value; });
  }

  // toast
  const t = $('.toast-k');
  if (t) setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 600); }, 4200);

  // bar dashboard
  document.querySelectorAll('.bar i[data-w]').forEach(b => setTimeout(() => b.style.width = b.dataset.w + '%', 150));

  // tampilkan/sembunyikan password
  const pw = $('#pw'), tg = $('#togglePw');
  if (pw && tg) tg.addEventListener('click', () => {
    const show = pw.type === 'password'; pw.type = show ? 'text' : 'password';
    tg.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  });
})();
