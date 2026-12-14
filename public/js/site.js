(function () {
  const header = document.querySelector('.site-header');
  const onScroll = () => header && header.classList.toggle('scrolled', window.scrollY > 24);
  onScroll(); addEventListener('scroll', onScroll, { passive: true });

  // reveal saat scroll
  const io = new IntersectionObserver((es) => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: .12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // filter + pencarian katalog
  const cards = [...document.querySelectorAll('.cf')];
  if (!cards.length) return;
  const chips = [...document.querySelectorAll('.chip')];
  const q = document.getElementById('q');
  const empty = document.querySelector('.empty');
  const count = document.getElementById('count');
  let kat = 'all';

  function apply() {
    const term = (q.value || '').toLowerCase().trim();
    let n = 0;
    cards.forEach(c => {
      const ok = (kat === 'all' || c.dataset.kategori === kat) && (!term || c.dataset.cari.includes(term));
      c.classList.toggle('hide', !ok);
      if (ok) n++;
    });
    empty.classList.toggle('show', n === 0);
    if (count) count.textContent = n;
  }
  chips.forEach(ch => ch.addEventListener('click', () => {
    chips.forEach(x => x.classList.remove('on')); ch.classList.add('on'); kat = ch.dataset.kat; apply();
  }));
  q.addEventListener('input', apply);

  // klik baris brand -> cari brand tsb
  document.querySelectorAll('.brand-row').forEach(r => r.addEventListener('click', () => {
    q.value = r.dataset.brand;
    chips.forEach(x => x.classList.toggle('on', x.dataset.kat === 'all')); kat = 'all'; apply();
    document.getElementById('koleksi').scrollIntoView({ behavior: 'smooth' });
  }));
})();
