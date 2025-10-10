(() => {
  const byId = (id) => document.getElementById(id);

  // Modal open/close (mínimo común) para que la UI no se bloquee
  document.addEventListener('click', (ev) => {
    const openBtn = ev.target.closest('[data-open-modal]');
    if (openBtn) {
      const sel = openBtn.getAttribute('data-open-modal');
      const modal = document.querySelector(sel);
      if (modal) modal.classList.add('open');
    }
    if (ev.target.matches('[data-close-modal]')) {
      const modal = ev.target.closest('.modal') || document.querySelector('.modal.open');
      if (modal) modal.classList.remove('open');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const m = document.querySelector('.modal.open');
      if (m) m.classList.remove('open');
    }
  });

  console.log('simulator.js (minimal) activo');

  // Toggle de grupos del sidebar
  document.addEventListener('click', (ev) => {
    const btn = ev.target.closest('.group-toggle');
    if (!btn) return;
    const group = btn.closest('.menu-group');
    if (group) group.classList.toggle('open');
  });
})();
