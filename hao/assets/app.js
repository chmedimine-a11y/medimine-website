(() => {
  const menuButton = document.querySelector('.mm-menu-toggle');
  const nav = document.querySelector('.mm-nav');
  const closeMenu = () => {
    nav?.classList.remove('mm-open');
    menuButton?.setAttribute('aria-expanded', 'false');
  };
  menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') !== 'true';
    menuButton.setAttribute('aria-expanded', String(isOpen));
    nav.classList.toggle('mm-open', isOpen);
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && menuButton?.getAttribute('aria-expanded') === 'true') {
      closeMenu();
      menuButton.focus();
    }
  });
  document.addEventListener('click', event => {
    if (!event.target.closest('.mm-nav-wrap')) closeMenu();
  });
  window.matchMedia('(min-width: 851px)').addEventListener('change', closeMenu);
  document.querySelectorAll('.mm-filter').forEach(button => {
    button.addEventListener('click', () => {
      const filter = button.dataset.filter;
      let count = 0;
      document.querySelectorAll('.mm-program-grid > article').forEach(card => {
        const visible = filter === 'all' || card.dataset.group === filter;
        card.hidden = !visible;
        if (visible) count++;
      });
      document.querySelectorAll('.mm-filter').forEach(other => other.setAttribute('aria-pressed', String(other === button)));
      const label = filter === 'all' ? 'all' : button.textContent.trim().toLowerCase();
      document.getElementById('mm-filter-status').textContent = filter === 'all'
        ? `Showing all ${count} programs`
        : `Showing ${count} ${label} ${count === 1 ? 'program' : 'programs'}`;
    });
  });
  function revealHash() {
    const id = decodeURIComponent(location.hash.slice(1));
    if (!id) return;
    const target = document.getElementById(id);
    if (!target) return;
    const wasHidden = target.hidden;
    if (wasHidden) document.querySelector('[data-filter="all"]')?.click();
    const details = target.querySelector('details');
    if (details) details.open = true;
    if (wasHidden) requestAnimationFrame(() => target.scrollIntoView({ block: 'start' }));
  }
  revealHash();
  window.addEventListener('hashchange', revealHash);
})();
